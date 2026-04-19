<?php

namespace App\Http\Controllers\App;

use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRule;
use Illuminate\Http\Request;

class AttendanceRuleController extends Controller
{
    public function index()
    {
        $rules = AttendanceRule::all();
        return Response::ok($rules, 200);
    }

    public function show($id)
    {
        $rule = AttendanceRule::find($id);
        if (!$rule) {
            return Response::fail('Attendance Rule not found', 404);
        }
        return Response::ok($rule, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'rule_name' => 'required',
        ]);
        $rule = AttendanceRule::create($request->all());
        return Response::ok($rule, 201, ['message' => 'Attendance Rule created successfully']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rule_name' => 'required',
        ]);
        $rule = AttendanceRule::find($id);
        if (!$rule) {
            return Response::ok(null, 404, ['message' => 'Attendance Rule not found']);
        }
        $rule->update($request->all());
        return Response::ok($rule, 200, ['message' => 'Attendance Rule updated successfully']);
    }

    public function destroy($id)
    {
        $rule = AttendanceRule::find($id);
        if (!$rule) {
            return Response::fail('Attendance Rule not found', 404);
        }
        $rule->delete();
        return Response::ok(null, 204, ['message' => 'Attendance Rule deleted successfully']);
    }
}
