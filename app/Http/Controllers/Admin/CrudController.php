<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $route;
    protected string $title;
    protected string $permission;
    protected array $fields = [];
    protected array $columns = [];
    protected array $rules = [];
    protected array $searchFields = ['name'];
    protected string $orderBy = 'id';
    protected string $orderDirection = 'desc';
    protected ?string $slugFrom = null;
    protected bool $hasShow = false;

    public function index(Request $request)
    {
        $query = $this->model::query();

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(function ($builder) use ($term) {
                foreach ($this->searchFields as $index => $field) {
                    $index === 0
                        ? $builder->where($field, 'like', $term)
                        : $builder->orWhere($field, 'like', $term);
                }
            });
        }

        $items = $query->orderBy($this->orderBy, $this->orderDirection)->paginate(15)->withQueryString();

        return view('admin.crud.index', $this->viewData([
            'items' => $items,
            'columns' => $this->columns(),
            'route' => $this->route,
            'title' => $this->title,
            'permission' => $this->permission,
        ]));
    }

    public function create()
    {
        return view('admin.crud.form', $this->viewData([
            'item' => null,
            'fields' => $this->fields(),
            'route' => $this->route,
            'title' => $this->title,
            'action' => route($this->route.'.store'),
            'method' => 'POST',
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);
        $data = $this->prepareData($request, null);
        $item = $this->model::create($data);
        $this->afterSave($item, $request, true);

        return redirect()->route($this->route.'.index')->with('success', $this->title.' created successfully.');
    }

    public function edit($id)
    {
        $item = $this->model::findOrFail($id);

        return view('admin.crud.form', $this->viewData([
            'item' => $item,
            'fields' => $this->fields(),
            'route' => $this->route,
            'title' => $this->title,
            'action' => route($this->route.'.update', $item->getKey()),
            'method' => 'PUT',
        ]));
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $this->validateRequest($request, $item->getKey());
        $item->update($this->prepareData($request, $item));
        $this->afterSave($item, $request, false);

        return redirect()->route($this->route.'.index')->with('success', $this->title.' updated successfully.');
    }

    public function show($id)
    {
        return redirect()->route($this->route.'.edit', $id);
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);

        if (! $this->canDestroy($item)) {
            return back()->with('error', 'This item is protected and cannot be deleted.');
        }

        $this->beforeDestroy($item);
        $item->delete();

        return redirect()->route($this->route.'.index')->with('success', $this->title.' deleted successfully.');
    }

    protected function fields(): array
    {
        return $this->fields;
    }

    protected function columns(): array
    {
        return $this->columns;
    }

    protected function viewData(array $extra = []): array
    {
        return $extra;
    }

    protected function validateRequest(Request $request, ?int $id = null): array
    {
        $rules = [];
        foreach ($this->rulesFor($id) as $field => $rule) {
            if (is_string($rule) && str_contains($rule, 'unique:')) {
                $rule = preg_replace_callback('/unique:([^|,]+),([^|]+)/', function ($matches) use ($id) {
                    return 'unique:'.$matches[1].','.$matches[2].($id ? ','.$id : '');
                }, $rule);
            }
            $rules[$field] = $rule;
        }

        return $request->validate($rules);
    }

    protected function rulesFor(?int $id): array
    {
        return $this->rules;
    }

    protected function prepareData(Request $request, $item): array
    {
        $data = [];

        foreach ($this->fields() as $field) {
            $name = $field['name'] ?? null;
            if (! $name || ! empty($field['pseudo'])) {
                continue;
            }

            $type = $field['type'] ?? 'text';

            if ($type === 'image') {
                if ($request->hasFile($name)) {
                    $data[$name] = app(ImageUploader::class)->upload($request->file($name), $field['folder'] ?? 'misc', $item?->{$name});
                } elseif ($item && $item->{$name}) {
                    $data[$name] = $item->{$name};
                }
                continue;
            }

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
                continue;
            }

            if (! empty($field['array']) && $type === 'textarea') {
                $lines = preg_split('/\r\n|\r|\n/', (string) $request->input($name, ''));
                $data[$name] = array_values(array_filter(array_map('trim', $lines)));
                continue;
            }

            if (! empty($field['slug_from']) && ! $request->filled($name)) {
                $data[$name] = Str::slug((string) $request->input($field['slug_from']));
                continue;
            }

            if ($type === 'password' && blank($request->input($name))) {
                continue;
            }

            if ($request->exists($name)) {
                $data[$name] = $request->input($name);
            }
        }

        if (! $item && ! array_key_exists('sort_order', $data)) {
            $data['sort_order'] = 0;
        }

        return $data;
    }

    protected function afterSave($item, Request $request, bool $created): void
    {
        //
    }

    protected function canDestroy($item): bool
    {
        return true;
    }

    protected function beforeDestroy($item): void
    {
        //
    }
}
