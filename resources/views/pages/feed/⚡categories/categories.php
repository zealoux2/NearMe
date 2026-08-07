<?php

use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    #[Computed]
    public function categories()
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function select(string $slug): void
    {
        $category = Category::query()->where('slug', $slug)->firstOrFail();

        $this->dispatch(
            'category-selected',
            categoryId: $category->id,
            categorySlug: $category->slug,
            categoryName: $category->name,
        );
    }
};