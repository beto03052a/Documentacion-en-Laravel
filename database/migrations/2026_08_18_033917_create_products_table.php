<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// Importaciones necesarias para trabajar con esquema BD

return new class extends Migration
{
    /**
     * Run the migrations.
     * Método que se ejecuta cuando corre: php artisan migrate
     * Crea/modifica tablas en la base de datos
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Schema::create(): Crea nueva tabla llamada 'products'
            
            $table->id();
            // Columna AUTO_INCREMENT PRIMARY KEY
            // Equivalente SQL: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            
            $table->string('name');
            // Columna VARCHAR(255) para nombre del producto
            
            $table->text('description')->nullable();
            // Columna TEXT para descripción
            // ->nullable(): permite valores NULL
            
            $table->decimal('price', 8, 2);
            // Columna DECIMAL(8,2) para precio
            // 8 dígitos totales, 2 decimales
            // Ejemplo: 99999.99
            
            $table->integer('quantity')->default(0);
            // Columna INTEGER para cantidad en stock
            // ->default(0): valor por defecto 0
            
            $table->string('sku')->unique();
            // Columna VARCHAR(255) para SKU (código producto)
            // ->unique(): índice único (no duplicados)
            
            $table->string('category')->default('general');
            // Columna VARCHAR para categoría
            // Valor por defecto: 'general'
            
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            // Columna ENUM con valores permitidos
            // Útil para estados predefinidos
            
            $table->timestamps();
            // Crea DOS columnas automáticamente:
            // created_at TIMESTAMP
            // updated_at TIMESTAMP
            // Laravel las actualiza automáticamente
            
            $table->softDeletes();
            // Crea columna deleted_at TIMESTAMP
            // Para borrado lógico (no elimina físicamente)
        });
    }

    /**
     * Reverse the migrations.
     * Método que se ejecuta cuando corre: php artisan:migrate:rollback
     * Elimina/deshace lo creado en up()
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        // Elimina la tabla 'products' si existe
        // Equivalente SQL: DROP TABLE IF EXISTS products
    }
};