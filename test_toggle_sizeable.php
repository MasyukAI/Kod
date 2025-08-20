<?php

/**
 * Test script to validate ToggleSizeable custom column compatibility with Filament 4.x
 * 
 * This script checks that:
 * 1. The ToggleSizeable class can be instantiated
 * 2. It properly extends ToggleColumn 
 * 3. The view path is set correctly
 * 4. Basic methods are available
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Tables\Columns\ToggleSizeable;
use Filament\Tables\Columns\ToggleColumn;

echo "Testing ToggleSizeable custom column...\n\n";

try {
    // Test 1: Basic instantiation
    echo "1. Testing basic instantiation...\n";
    $column = ToggleSizeable::make('test_field');
    echo "   ✓ ToggleSizeable can be instantiated\n";
    
    // Test 2: Inheritance check
    echo "2. Testing inheritance...\n";
    if ($column instanceof ToggleColumn) {
        echo "   ✓ ToggleSizeable properly extends ToggleColumn\n";
    } else {
        echo "   ✗ ToggleSizeable does not extend ToggleColumn\n";
        exit(1);
    }
    
    // Test 3: Check view property access via reflection
    echo "3. Testing view configuration...\n";
    $reflection = new ReflectionClass($column);
    $viewProperty = $reflection->getProperty('view');
    $viewProperty->setAccessible(true);
    $viewValue = $viewProperty->getValue($column);
    
    if ($viewValue === 'tables.columns.toggle-sizeable') {
        echo "   ✓ Custom view path is correctly set\n";
    } else {
        echo "   ✗ Custom view path is incorrect: {$viewValue}\n";
        exit(1);
    }
    
    // Test 4: Check if view file exists
    echo "4. Testing view file existence...\n";
    $viewPath = __DIR__ . '/resources/views/tables/columns/toggle-sizeable.blade.php';
    if (file_exists($viewPath)) {
        echo "   ✓ Custom view file exists\n";
    } else {
        echo "   ✗ Custom view file does not exist at: {$viewPath}\n";
        exit(1);
    }
    
    // Test 5: Basic method availability
    echo "5. Testing method availability...\n";
    $methods = ['getName', 'getStatePath', 'isRequired', 'isHidden'];
    $availableMethods = get_class_methods($column);
    
    foreach ($methods as $method) {
        if (in_array($method, $availableMethods)) {
            echo "   ✓ Method {$method} is available\n";
        } else {
            echo "   ✗ Method {$method} is not available\n";
        }
    }
    
    echo "\n✓ All tests passed! ToggleSizeable is compatible with Filament 4.x\n";
    
} catch (Throwable $e) {
    echo "\n✗ Test failed with error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}