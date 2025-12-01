use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlocksTable extends Migration
{
    public function up()
    {
        Schema::create('flocks', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('breed');
            $table->enum('type', ['layer', 'broiler', 'breeder']);
            $table->date('hatch_date');
            $table->unsignedInteger('initial_count');
            $table->unsignedInteger('current_count');
            $table->timestamps();
        });
    }
    // ... down() method
}