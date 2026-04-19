<?php

namespace App\Http\Controllers\App;

use App\Helpers\Response;
use App\Http\Controllers\Controller;
use App\Models\LeaveRule;
use Illuminate\Http\Request;

class LeaveRuleController extends Controller
{
    public function index()
    {
        $leaveRules = LeaveRule::all();
        return Response::ok($leaveRules);
    }

    public function show($id)
    {
        $leaveRule = LeaveRule::findOrFail($id);
        if (!$leaveRule) {
            return Response::fail(['message' => 'Leave rule not found'], 404);
        }
        return Response::ok($leaveRule);
    }

    public function store(Request $request)
    {
        $leaveRule = new LeaveRule();
        $leaveRule->rule_name = $request->rule_name;
        $leaveRule->save();

        return Response::ok($leaveRule, 201);
    }

    public function update(Request $request, $id)
    {
        $leaveRule = LeaveRule::findOrFail($id);
        if (!$leaveRule) {
            return Response::fail(['message' => 'Leave rule not found'], 404);
        }
        $leaveRule->update($request->all());
        return Response::ok($leaveRule, 200, ['message' => 'Leave rule updated successfully']);
    }

    public function destroy($company_id, $id)
    {
        $leaveRule = LeaveRule::findOrFail($id);
        if (!$leaveRule) {
            return Response::fail(['message' => 'Leave rule not found'], 404);
        }
        $leaveRule->delete();
        return Response::ok(['message' => 'Leave rule deleted successfully']);
    }
}
