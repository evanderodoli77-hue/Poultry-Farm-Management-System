namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flock extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'breed', 'type', 'hatch_date', 'initial_count', 'current_count'
    ];

    public function feedRecords()
    {
        return $this->hasMany(FeedRecord::class);
    }

    public function eggProductions()
    {
        return $this->hasMany(EggProduction::class);
    }
    
    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }
}