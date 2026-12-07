<?php
namespace App\Observers;

use App\Models\MenuItem;
use App\Helpers\CacheHelper;
use App\Observers\Concerns\InvalidatesCache;
use Illuminate\Support\Str;

class MenuItemObserver
{
    use InvalidatesCache;

    public function saved(MenuItem $menuItem): void
    {
        $this->invalidateCacheAfterCommit($menuItem, CacheHelper::MODEL_MENU_ITEM);
    }

    public function deleted(MenuItem $menuItem): void
    {
        $this->invalidateCacheAfterCommit($menuItem, CacheHelper::MODEL_MENU_ITEM);
    }

    public function creating(MenuItem $menuItem): void
    {
        $this->treeUpdate($menuItem);
    }

    public function updating(MenuItem $menuItem): void
    {
        $this->treeUpdate($menuItem);
    }

    private function treeUpdate(MenuItem $menuItem)
    {
        $name = $menuItem->name;
        $slug = $menuItem->slug ?? Str::lower($menuItem->name);

        $nameTree = $name;
        $slugTree = $slug;
        if ($menuItem->parent_id) {
            if (! $menuItem->relationLoaded('parent')) {
                $menuItem->load('parent');
            }
            $slugTree = "{$menuItem->parent->slug_tree}/{$slugTree}";
            $nameTree = "{$menuItem->parent->name_tree} - {$nameTree}";
        }
        $menuItem->slug_tree = $slugTree;
        $menuItem->name_tree = $nameTree;
    }
}
