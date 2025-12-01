namespace App\Http\Controllers;

use App\Models\Flock;
use Illuminate\Http\Request;

class FlockController extends Controller
{
    // ... index, create methods

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:flocks,name',
            'breed' => 'required',
            'type' => 'required|in:layer,broiler,breeder',
            'hatch_date' => 'required|date',
            'initial_count' => 'required|integer|min:1',
        ]);

        // Create the flock, setting current_count equal to initial_count
        Flock::create([
            ...$request->all(),
            'current_count' => $request->initial_count, 
        ]);

        return redirect()->route('flocks.index')
                         ->with('success', 'Flock created successfully.');
    }
    
    // ... show, edit, update, destroy methods
}