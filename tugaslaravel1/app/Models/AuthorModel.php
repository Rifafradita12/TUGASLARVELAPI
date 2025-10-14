<?php

namespace App\Models;

class AuthorModel
{
    public function getAllAuthors()
    {
        return [
            ['id' => 1, 'name' => 'J.K. Rowling', 'country' => 'UK'],
            ['id' => 2, 'name' => 'Stephen King', 'country' => 'USA'],
            ['id' => 3, 'name' => 'Agatha Christie', 'country' => 'UK'],
            ['id' => 4, 'name' => 'George Orwell', 'country' => 'UK'],
            ['id' => 5, 'name' => 'Haruki Murakami', 'country' => 'Japan'],
        ];
    }
}
