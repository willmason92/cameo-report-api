<?php

namespace App\Http\Controllers\Api\Reports;

use App\Http\Controllers\Controller;
use App\Models\ResolutionType;
use Illuminate\Http\Request;

class WorkTaskResolutionReportController extends Controller
{
     /**
     * Return a summary of work tasks grouped by resolution type within chosen date range.
     *
     * This endpoint retrieves all resolution types that have associated work tasks
     * created between the provided `from` and `to` dates.
     * - Excludes any work tasks that have a stage of "Draft" or "Archived"
     * - Ignores tasks that do not have a resolution type assigned. 
     * 
     * The response includes each resolution type's ID, name, description, and the count of matching tasks.
     *
     *
     * @param  \Illuminate\Http\Request  $request  The incoming HTTP request containing
     *                                            the `from` and `to` query parameters

     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after_or_equal:from'],
        ]);

        $results = ResolutionType::query()
            // Select only the fields we want from resolution_types table.
            ->select('resolution_types.id', 'resolution_types.name', 'resolution_types.description')
            
            // Add a raw COUNT aggregate for the number of work tasks per resolution type.
            // Using COUNT at the database level ensures efficiency instead of counting in PHP.
            ->selectRaw('COUNT(work_tasks.id) as count')
            
            // Join the work_tasks table on resolution_type_id.
            ->join('work_tasks', 'work_tasks.resolution_type_id', '=', 'resolution_types.id')
            
            // Join the calls table through work_tasks to access the call stage.
            // This allows us to filter out tasks belonging to Draft or Archived calls.
            ->join('calls', 'calls.id', '=', 'work_tasks.call_id')

            // Filter tasks by created_at using the validated 'from' and 'to' query parameters.
            ->whereBetween('work_tasks.created_at', [
                $validated['from'],
                $validated['to'],
            ])
                
            // Exclude any work tasks that do not have a resolution type assigned.
            ->whereNotNull('work_tasks.resolution_type_id')
            
            // Exclude work tasks whose parent call is Draft or Archived.
            ->whereNotIn('calls.stage', ['Draft', 'Archived'])

            // Group by resolution type fields so the COUNT works correctly per type.
            // Grouping by all selected resolution_type fields avoids SQL errors and ensures
            // consistency with the selected columns.
            ->groupBy('resolution_types.id', 'resolution_types.name', 'resolution_types.description')
            ->get();

        // Return the results as a JSON response with the key 'resolution_types'.
        return response()->json([
            'resolution_types' => $results,
        ]);
    }
}
