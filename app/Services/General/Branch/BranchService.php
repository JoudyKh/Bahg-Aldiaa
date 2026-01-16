<?php

namespace App\Services\General\Branch;
use App\Constants\Constants;
use App\Http\Resources\BranchResource;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;

class BranchService
{
    /**
     * Create a new class instance.
     */
    protected $isAdmin;

    public function __construct()
    {
        $this->isAdmin = Auth::user()?->hasRole(Constants::ADMIN_ROLE);
    }
    public function getAll($request)
    {
        $branches = Branch::with('images')->orderByDesc($request->trash ? 'deleted_at' : 'created_at');
        if ($request->trash && $this->isAdmin) {
            $branches->onlyTrashed();
        }
        if($request->is_special)
        {
            $branches->where('is_special', 1);
        }
        $branches = $branches->paginate(config('app.pagination_limit'));
        return BranchResource::collection($branches);
    }

}
