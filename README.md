<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# laravel modullar development project

    sudo apt update
    sudo apt install php php-cli php-mysql php-mbstring php-xml php-curl unzip mysql-server composer -y

# create database

    sudo mysql
    
    CREATE DATABASE my_laravel_db;
    CREATE USER 'dev_user'@'localhost' IDENTIFIED BY 'password123';
    GRANT ALL PRIVILEGES ON my_laravel_db.* TO 'dev_user'@'localhost';
    FLUSH PRIVILEGES;
    EXIT;
#  ติดตั้ง Laravel Breeze บน Ubuntu
เริ่มจากสร้างโปรเจกต์ใหม่และติดตั้ง Breeze เพื่อทำระบบ Auth พื้นฐานก่อนครับ:

#สร้างโปรเจกต์ใหม่
    
    composer create-project laravel/laravel my-erp-project
    cd my-erp-project

#ติดตั้ง Breeze (แนะนำเลือก Blade เพื่อความง่ายในการปรับแต่งแบบ Server-side)
    
    composer require laravel/breeze --dev
    php artisan breeze:install blade

#ตั้งค่าฐานข้อมูลใน .env แล้ว Run Migration
    
    php artisan migrate
    sudo apt install npm

    npm install
    npm run build
    npm run dev

# ติดตั้ง Module Package

    composer require nwidart/laravel-modules
# การตั้งค่า Autoload
เพื่อให้ระบบหา Module เจอ คุณต้องเพิ่มบรรทัดนี้ใน composer.json:

    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Modules\\": "Modules/",
            "Database\\Factories\\": "database/factories/",
            "Database\\Seeders\\": "database/seeders/"
        }
    }
จากนั้นรัน 
  
    composer dump-autoload
# สร้าง Module ใหม่ (เหมือนสร้าง Odoo Addon)
สมมติว่าคุณต้องการสร้างโมดูล "Inventory" เหมือนใน Odoo:

    php artisan module:make Inventory
# ใช้ Database mysql
เนื่องจากคุณคุ้นเคยกับ mysql จากการทำ Odoo ให้เปลี่ยนในไฟล์ .env:

    Code snippet
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=your_db_name
    DB_USERNAME=your_user
    DB_PASSWORD=your_password

# สร้าง Model ด้วยคำสั่ง Module
รันคำสั่งนี้ใน Terminal (บน Ubuntu):

    php artisan module:make-model Product Inventory -m
# การนิยาม Fields (Migration)
เปรียบเสมือนการเขียน _columns หรือ fields ใน Odoo ครับ ให้ไปที่ 
Modules/Inventory/Database/Migrations/xxxx_create_products_table.php:

    public function up()
    {
        Schema::create('inventory_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique(); // เหมือน default_code ใน Odoo
            $table->text('description')->nullable();
            $table->decimal('list_price', 15, 2)->default(0.00);
            $table->integer('qty_available')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps(); // เก็บ create_date, write_date อัตโนมัติ
        });
    }
# ตัวอย่าง Model (Entity)
ไปที่ Modules/Inventory/App/Model/Product.php เราจะทำให้มันทำงานคล้าย Odoo โดยการเพิ่ม Scopes หรือ Accessors ครับ:

    <?php

    namespace Modules\Inventory\Entities;
    
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    
    class Product extends Model
    {
          use HasFactory;
      
          // กำหนดชื่อ Table (เหมือน _name ใน Odoo)
          protected $table = 'products';
      
          // กำหนด fields ที่อนุญาตให้เขียนข้อมูลลงไปได้ (เหมือนการกำหนด fields ใน create/write)
          protected $fillable = [
              'name', 
              'code', 
              'description', 
              'list_price', 
              'qty_available', 
              'active'
          ];
      
          /**
           * ตัวอย่าง Computed Field (เหมือน fields.Float(compute='_compute_total'))
           * ใน Laravel เรียกว่า Accessors
           */
          public function getPriceWithVatAttribute()
          {
              return $this->list_price * 1.07;
          }
      
          /**
           * ตัวอย่าง Domain/Filter (เหมือนการเขียน Domain ใน Odoo)
           * เรียกว่า Query Scopes
           */
          public function scopeActive($query)
          {
              return $query->where('active', true);
          }
        }
# การสร้างเมนูในแต่ละโมดูล (เหมือน __manifest__.php)
  แทนที่จะไปแก้ไฟล์ navigation.blade.php บ่อยๆ ให้คุณสร้างไฟล์ config สำหรับเมนูในแต่ละโมดูล เช่น 
  Modules/Inventory/Config/config.php

      return [
            'name' => 'Inventory',
            'menus' => [
                [
                    'title' => 'Inventory',
                    'icon'  => 'box-seam', // ใช้ Bootstrap Icons หรือ FontAwesome
                    'route' => 'inventory.index',
                    'sub_menus' => [
                        ['title' => 'Products', 'route' => 'inventory.products.index'],
                        ['title' => 'Stock Moves', 'route' => 'inventory.moves'],
                    ]
                ]
            ]
        ];
# โค้ดที่ปรับปรุงแล้ว (ส่วน Navigation Links)
เปลี่ยนตรงช่วง @foreach(Module::allEnabled() as $module) เป็นแบบนี้ครับ:

    <!-- Navigation Links -->
    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-nav-link>
        @foreach(Module::allEnabled() as $module)
            @php
                $menus = config($module->getLowerName() . '.menus');
            @endphp

            @if($menus)
                @foreach($menus as $menu)
                    @if(isset($menu['sub_menus']))
                        <div class="hidden sm:flex sm:items-center sm:ms-4">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button
                                        class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition duration-150 ease-in-out h-16">
                                        <div>{{ $menu['title'] }}</div>
                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                   @foreach($menu['sub_menus'] as $sub)
                                    @if (Route::has($sub['route']))
                                        <x-dropdown-link :href="route($sub['route'])">
                                            {{ $sub['title'] }}
                                        </x-dropdown-link>
                                    @else
                                        <hr/>
                                    @endif
                                @endforeach
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @else
                        <x-nav-link :href="route($menu['route'])" :active="request()->routeIs($menu['route'] . '*')">
                            {{ $menu['title'] }}
                        </x-nav-link>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div> 

# ต้องลงทะเบียน Route (สำคัญมาก)
ถ้าคุณระบุชื่อ route ในไฟล์ config แต่ใน Routes/web.php ของโมดูลยังไม่ได้สร้างหน้าเว็บนั้นไว้ Laravel จะ Error ทันที เพราะหาเส้นทางไม่เจอ
Modules/Inventory/routes/web.php

# ต้องรันคำสั่งเช็กสถานะ Module
ใน Ubuntu ให้รันคำสั่งนี้เพื่อให้แน่ใจว่าโมดูลถูกเปิดใช้งานแล้ว:

    <?php

    use Illuminate\Support\Facades\Route;
    use Modules\Inventory\App\Http\Controllers\InventoryController;
    use Modules\Inventory\App\Http\Controllers\ProductController; 
    
    Route::group([], function () {
        Route::resource('inventory', InventoryController::class)->names('inventory');
    });
    Route::resource('inventory', InventoryController::class);
    Route::resource('products', ProductController::class)->names('inventory.products');

# เช็กว่าโมดูลเปิดอยู่ไหม

    php artisan module:list

# ถ้าสถานะเป็น Disabled ให้เปิดใช้งาน
    
    php artisan module:enable Inventory
# การจัดการ Cache (ถ้าแก้แล้วไม่ขึ้น)
บางครั้ง Laravel จำค่า Config เก่า ให้รันคำสั่งล้าง Cache ครับ:

    php artisan config:clear
    php artisan route:clear
# โครงสร้างที่แนะนำ (แยก Controller)
เพื่อให้จัดการง่ายในอนาคต (Easy to maintain) ควรมีลักษณะนี้:
InventoryController.php -> จัดการเรื่องภาพรวม หรือ Stock Moves
ProductController.php -> จัดการเรื่องข้อมูลสินค้า
สร้าง Controller ใหม่สำหรับ Product:

    php artisan module:make-controller ProductController Inventory

# ตรวจสอบไฟล์ Migration
เช็คว่ามีไฟล์สร้างตารางอยู่ในโมดูลหรือยัง โดยไปที่:
Modules/Inventory/Database/Migrations/xxxx_xx_xx_create_inventory_products_table.php

ในไฟล์นั้นควรมีโครงสร้างแบบนี้:

    public function up()
    {
        Schema::create('inventory_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->decimal('list_price', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

# รัน migration เพื่อสร้าง table ทั้งหมดที่ยังไม่มี

    php artisan migrate
    php artisan module:migrate Inventory

    php artisan serve --host=0.0.0.0 --port=9000

    

        
