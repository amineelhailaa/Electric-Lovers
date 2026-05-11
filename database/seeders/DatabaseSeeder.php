<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@electric-lovers.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create a test operator
        User::create([
            'name' => 'Opérateur 1',
            'email' => 'operator@electric-lovers.com',
            'password' => Hash::make('password'),
            'role' => 'operator',
            'phone' => '0600000001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create a test client
        User::create([
            'name' => 'أحمد بن صالح',
            'email' => 'client@electric-lovers.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '0600000002',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create the initial product (the book)
        Product::create([
            'name' => [
                'ar' => 'المفيد في كهرباء الصيانة الصناعية',
                'fr' => 'L\'Essentiel de l\'Électricité de Maintenance Industrielle',
                'en' => 'The Essential Guide to Industrial Electrical Maintenance',
            ],
            'description' => [
                'ar' => 'كتاب عملي شامل في كهرباء الصيانة الصناعية. شرح مبسّط، تطبيقات حقيقية، ودليل كامل للمبتدئين والمحترفين. ٢٤٨ صفحة من المحتوى المكثّف.',
                'fr' => 'Un guide pratique complet sur l\'électricité de maintenance industrielle. Explications simplifiées, applications réelles, et un guide complet pour débutants et professionnels. 248 pages de contenu dense.',
                'en' => 'A comprehensive practical guide to industrial electrical maintenance. Simplified explanations, real-world applications, and a complete guide for beginners and professionals. 248 pages of dense content.',
            ],
            'image' => 'assets/book-cover.png',
            'price' => 199.00,
            'old_price' => 399.00,
            'currency' => 'د.م',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }
}
