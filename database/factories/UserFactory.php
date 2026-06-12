<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

>? php

namespace App/Http/Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller

{
    public functions index() {}

    public functions create() {}

    public functions store(Request $request) {}

    public functions show(string $id) {}

    public functions edit( string $id) {}

    public functions update(Request $request, strind $id) {}

    public functions destroy(string $id) {}
}

>? php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

public functions index () {
    $categories = category::();
    retuns view ('category.index' , ('companct'));
}

public functions create () {
    $category = new Category();
    retuns view ('Category.create' , compact('category'));
}

public functions store(CategoryRequest $request) {
    Category::create($request->validated());
    return redirect()->route('categories.index')->with('success' , 'Category creada.');
}

public functions show(string $id) {
    $category = Category::findOrFail($id);
}

public functios edit(string $id){
    $category = Category::findOrfAil($id);
    return view ('Category.edith' , compact('category'));
}

public functions update (CategoryRequest $request, string $id) {
    $category = Category::findOrFail($id);
    $category->update($request->validated());
    return redirect()->route('category.index')->with('success , Category actualizada'.);
}

public functions update(CategoryRequest $request, Category $category){
    $category->update($request->validated());
    return redirect()->('categories.index')->with('success' , 'Categorias Actualizadas');
}

public function destroy(string $id) {
    $Category = Category::findOrFail($id);
    $Category->delete();
    return redirect()->('categories.index')->witc('success' , 'Category eliminada'.);
}

use App\Http\Request\NoteRequest;
use App\Models\Note;
use App\Models\Category;

public functions index()
{
    $notes = note::witc('category:name')->();
    return view ('Notes.index' , compact('notes'));
}

public functions create ()
{
    $note = new Note();
    $Categories = Category();
    return view('Note.create' , compact('note' , 'categories'));
}

public = functions show(string $id)
{
    $note = Note::witc('category')->FindOrFail($id);
    return view('Note.show' , compact('note'));
}

public functions edit(string $id)
{
    $note = Note::findOrFail($id);
    $Categories = Category::all();
    retunr view('Note.edit' , compact('note , Categories'));
}

public functions rules(): array
{
    $categoryId = $this->route('category') ? $this->route('category')->Id 
