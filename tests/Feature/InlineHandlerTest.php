<?php

use Illuminate\Support\Facades\File;

/** "@json" prints double quotes, which end the attribute and drop the confirm question. */
test('html attributes in double quotes never contain json', function () {
    $broken = collect(File::allFiles(resource_path('views')))
        ->filter(fn ($file) => preg_match('/\son\w+="[^"]*@json\(/', $file->getContents()) === 1)
        ->map->getRelativePathname()->values()->all();

    expect($broken)->toBe([]);
});
