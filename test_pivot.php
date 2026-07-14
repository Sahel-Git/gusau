<?php
$attr = App\Models\Attribute::firstOrCreate(['slug' => 'test-attr-1'], ['name' => 'Test', 'type' => 'text']);
$cat = App\Models\Category::first();
$cat->attributes()->syncWithoutDetaching([$attr->id => ['sort_order' => 1]]);
dump($cat->attributes()->where('attributes.id', $attr->id)->first()->pivot->sort_order);
$cat->attributes()->detach($attr->id);
$attr->delete();
