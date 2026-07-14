<?php
$cat = App\Models\Category::where('slug', 'solar-panels')->first();
if($cat) {
    dump('Count: ' . $cat->attributes()->count());
    dump('Duplicates (should be 0): ' . ($cat->attributes()->count() - $cat->attributes()->distinct('attributes.id')->count()));
    foreach($cat->attributes as $attr) {
        dump($attr->name . ' [' . $attr->pivot->sort_order . ']');
    }
} else {
    dump('Category not found');
}
