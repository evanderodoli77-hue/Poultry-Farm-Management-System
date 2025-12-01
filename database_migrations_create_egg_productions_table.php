// ... inside the up() method
Schema::create('egg_productions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('flock_id')->constrained()->onDelete('cascade');
    $table->date('date');
    $table->unsignedInteger('total_count');
    $table->unsignedInteger('broken_count')->default(0);
    $table->unsignedInteger('small_count')->default(0);
    $table->unsignedInteger('medium_count')->default(0);
    $table->unsignedInteger('large_count')->default(0);
    $table->timestamps();
});