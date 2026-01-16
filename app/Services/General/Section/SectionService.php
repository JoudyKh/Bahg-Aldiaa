<?php

namespace App\Services\General\Section;

use App\Models\Section;
use App\Constants\Constants;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\SectionResource;

class SectionService
{
    /**
     * Create a new class instance.
     */
    protected $isAdmin;

    public function __construct()
    {
        $this->isAdmin = Auth::user()?->hasRole(Constants::ADMIN_ROLE);
    }

    public function getAll($request, Section $parentSection = null)
    {
        if ($parentSection) {
            $sections = Section::with('subSections')
                ->where('parent_id', $parentSection->id);
        } else {
            $sections = Section::with('subSections')
                //new
                ->whereNull('parent_id')
                ->orderByDesc($request->trash ? 'deleted_at' : 'created_at');
        }
        if ($request->trash && $this->isAdmin) {
            $sections->onlyTrashed();
        }
        if ($request->is_special) {
            $sections->where('is_special', 1);
        }
        $sections = $sections->paginate(config('app.pagination_limit'));
        return SectionResource::collection($sections);
    }
}
