<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;

class PostController extends CrudController
{
    protected string $model = BlogPost::class;
    protected string $route = 'admin.posts';
    protected string $title = 'Blog post';
    protected string $permission = 'blog.manage';
    protected array $searchFields = ['title', 'excerpt', 'body'];

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'required' => true, 'slug_from' => 'title'],
            ['name' => 'excerpt', 'label' => 'Short excerpt', 'type' => 'textarea', 'rows' => 2],
            ['name' => 'body', 'label' => 'Article', 'type' => 'textarea', 'required' => true, 'rows' => 12],
            ['name' => 'image', 'label' => 'Cover image', 'type' => 'image', 'folder' => 'posts'],
            ['name' => 'meta_title', 'label' => 'Meta title'],
            ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
            ['name' => 'published_at', 'label' => 'Published at', 'default' => ''],
            ['name' => 'sort_order', 'label' => 'Sort order'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'format' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'slug', 'label' => 'Slug'],
            ['key' => 'is_published', 'label' => 'Published', 'format' => 'bool'],
            ['key' => 'published_at', 'label' => 'Published at', 'format' => 'datetime'],
        ];
    }

    protected function rulesFor(?int $id): array
    {
        return [
            'title' => 'required|string|max:180',
            'slug' => 'required|string|max:180|unique:blog_posts,slug'.($id ? ','.$id : ''),
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'meta_title' => 'nullable|string|max:180',
            'meta_description' => 'nullable|string|max:300',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'nullable|integer',
        ];
    }

    protected function afterSave($item, \Illuminate\Http\Request $request, bool $created): void
    {
        if ($item->is_published && ! $item->published_at) {
            $item->update(['published_at' => now()]);
        }
    }
}
