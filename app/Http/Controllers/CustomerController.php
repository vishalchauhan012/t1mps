<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCustomerRequest;
use App\Models\Customer;
use App\Models\CustomerRole;
use Illuminate\Database\QueryException;

class CustomerController extends Controller{

    public function index(){
        $customer = new Customer;
        return response()->json($customer->with(['role'])->orderBy('id', 'desc')->get());
    }

    public function store(AddCustomerRequest $request){
        try {

            $customer = json_decode($request->data, true);

            $customerInstance = Customer::updateOrCreate(['id' => $customer['id']], $customer);

            return response()->json($customerInstance->load([ 'role']));
        }
        catch (QueryException $e){
            return response()->json($e);
        }
    }

    public function show(Customer $customer){
        return response()->json($customer->load([ 'role']));
    }

    public function destroy(Customer $customer){
        return $customer->delete();
    }

    public function getColumns(){
        $customer = new Customer();
        $customer = $customer->getTableColumns();
        $customerRole = new CustomerRole();
        $customerRole = $customerRole->getTableColumns();
        $data = [];
        $data['customer'] = $customer;
        $data['role'] = $customerRole;
        return response()->json($data);
    }

    public function search(AddCustomerRequest $request){

        try{
            $customer = new Customer();

            $queryObj = new \stdClass();

            foreach ($request->all() as $key => $fields) {

                $fields = json_decode($fields);
                if ($key == "Customer"){
                    foreach ($fields as $field) {
                        $queryObj->query = $customer;
                        $queryObj->field = $field;
                        $customer = $this->refineQuery($queryObj);
                    }
                }
                else{
                    $customer = $customer->whereHas($key, function ($query) use ($fields, $queryObj){
                        foreach ($fields as $field) {
                            $queryObj->query = $query;
                            $queryObj->field = $field;
                            $query = $this->refineQuery($queryObj);
                        }
                        return $query;
                    });
                }
            }

            return $customer->with([ 'role'])->orderBy('id', 'desc')->get();
        }
        catch (QueryException $e){
            return response()->json($e);
        }
    }

    public function refineQuery($queryObj){

        if ($queryObj->field->value != ''){

            if($queryObj->field->operator == '...'){
                $values = explode("...", $queryObj->field->value);
                $queryObj->query = $queryObj->query->whereBetween($queryObj->field->column, [(int)$values[0], (int)$values[1]]);
            }
            else{

                // If no operator provided, set to equal
                if ($queryObj->field->operator == ''){
                    $queryObj->field->operator = 'like';
                }
                if (is_numeric($queryObj->field->value)){
                    if ($queryObj->field->operator == 'like')
                        $queryObj->field->operator = '=';
                    elseif ($queryObj->field->operator == 'not like')
                        $queryObj->field->operator = '!=';

                    $queryObj->query = $queryObj->query->where($queryObj->field->column, $queryObj->field->operator, +$queryObj->field->value); // (+) here is used for type cast (converting string to int)
                }
                else if((bool)strtotime($queryObj->field->value)){
                    if ($queryObj->field->operator == 'like')
                        $queryObj->field->operator = '=';

                    $queryObj->query = $queryObj->query->where($queryObj->field->column, $queryObj->field->operator, $queryObj->field->value);
                }
                else{
                    $queryObj->query = $queryObj->query->where($queryObj->field->column, $queryObj->field->operator, "%".$queryObj->field->value."%");
                }
            }
        }

        return $queryObj->query;
    }

    public function next($id){
        $customer = new Customer;
        $customer = $customer->with(['role'])->where('id', '>', $id)->first();
        return response()->json($customer);
    }

    public function previous($id){
        $customer = new Customer;
        $customer = $customer->with(['role'])->where('id', '<', $id)->first();
        return response()->json($customer);
    }

    public function first(){
        $customer = new Customer;
        $customer = $customer->with(['role'])->first();
        return response()->json($customer);
    }

    public function last(){
        $customer = new Customer;
        $customer = $customer->with(['role'])->orderBy('id','desc')->first();
        return response()->json($customer);
    }

    public function customerInfo(){
        $customerRole = new CustomerRole();
        return response()->json($customerRole->get());
    }

}
