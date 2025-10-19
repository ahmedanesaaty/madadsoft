<?php

namespace App\Http\Controllers\Api\Whats;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContactRequset;
use App\Models\Accounts\Account;
use App\Models\Whatsapp\Contact;
use App\Traits\GeneralTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    use GeneralTrait;
    public function index()
    {  $contacts = Contact::where('entity_id', Auth::user()->entity->id)->get();
        return $this->returnData('contacts', $contacts, 'Contact list retrieved successfully');
       // return response()->json(['message' => 'Contact list retrieved successfully'], 200);
    }

    public function store(ContactRequset $request)
    {
     try
        {


         $mobile = $request->input('mobile');
         $account_id = $request->input('account_id');

        // Validate the request data
        // $mobileExt =Account::where(['mobile'=>$mobile, 'entity_id' => Auth::user()->entity->id])->first();
        // if (empty($mobileExt)) {
        //    return $this->returnError('mobile not exists', 409);
        // }


        //Check if the account ID exists in the database
        $accountIdExt =Account::where(['id'=>$account_id, 'entity_id' =>Auth::user()->entity->id])->first();
        if (empty($accountIdExt)) {
            return $this->returnError('account_id not exists', 409);
        }
        // Create a new contact
         $contact = new Contact();
         $contact->account_id = $account_id;
         $contact->entity_id = Auth::user()->entity->id;
         $contact->mobile = $mobile;
         $contact->active = $request->input('active', true);

         $contact->currency = $request->input('currency', 'YER');
         $contact->target = $request->input('target');
         $contact->name_teller_account = $request->input('name_teller_account');

         //$contact->name =$request->input('name')?? $request->input('name_teller_account');

         //$contact->transfer_type = $request->input('transfer_type', 1)
         $contact->save();
          return $this->returnSuccessMessage('Contact created successfully', '200', true);

        }
        catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }
    }

    public function update( Request $request, $id)
    {
       try{
        // Validate the request data
        $request->validate([
          'mobile' => 'string',
            'active' => 'boolean',
            'name_teller_account' => 'string',
            'transfer_type' => 'integer|in:1,0',
            'account_id' => 'integer',
            'currency' => 'string',
            'target' => 'string',
        ]);
        $account_id = $request->input('account_id');

        if ($account_id) {
            $accountExists = Account::where('id', $account_id)
                ->where('entity_id', Auth::user()->entity->id)
                ->exists();

            if (! $accountExists) {
                return $this->returnError('account_id not exists', 409);
            }
        }
        Contact::where('id', $id)
            ->update($request->all());
          return $this->returnSuccessMessage('Contact updated successfully', '200', true);
        }
        catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try{
            $contact = Contact::find($id);
            if (!$contact) {
                return $this->returnError('Contact not found', 404);
            }
            $contact->delete();
            return $this->returnSuccessMessage('Contact deleted successfully', '200', true);
        }
        catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }

    }
    public function show($id)
    {
        try{
            $contact = Contact::find($id);
            if (!$contact) {
                return $this->returnError('Contact not found', 404);
            }
            return $this->returnData('contact', $contact, 'Contact retrieved successfully');
        }
        catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }
    }
}
