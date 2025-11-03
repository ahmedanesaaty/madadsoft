<?php

namespace App\Http\Controllers\Api\Acount;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AcountRequest;
use App\Models\Accounts\Account;
use App\Models\Accounts\Category;
use App\Models\Accounts\Currency;
use App\Traits\GeneralTrait;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Nette\Schema\Expect;
use IFRS\Models\Entity;
class AcountController extends Controller
{
    use GeneralTrait;

    public function  getMainAcount(){

        try{

          $category=Category::where('entity_id',Auth::user()->entity->id)->select(['id','name','category_type'])->get();
          return $this->returnData('mainAccounts', $category, 'تم بنجاح');
        }
        catch(\Exception $exp){
            return $this->returnError($exp->getCode(), $exp->getMessage());

        }

       }

       public function getBrancheAcount(){

        try{

            $account=Account::where('entity_id',Auth::user()->entity->id)->get();
            return $this->returnData('brancheAccounts', $account, 'تم بنجاح');
            }
            catch(\Exception $exp){
                return $this->returnError($exp->getCode(), $exp->getMessage());

            }
         }





       public function  getCurrancy(){

        try{


          $currency=Currency::where('entity_id',Auth::user()->entity->id)->select(['id','name'])->get();
          return $this->returnData('currncy', $currency, 'تم بنجاح');
        }
        catch(\Exception $exp){
            return $this->returnError($exp->getCode(), $exp->getMessage());

        }

       }




    public function  addBrancheAcount(AcountRequest $request){

        try {

            $category = Category::find($request['category_id']);


            $accountType = $category->category_type;

            // mobile شرط وجود الموبايل فقط للحسابات المدينة أو الدائن
            if (in_array($accountType, [Account::PAYABLE, Account::RECEIVABLE]) && empty($validated['mobile'])) {
                return $this->returnError('mobile', 'Mobile is required for this category type.');

            }

            Account::create([
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'currency_id' =>$request->input('currency_id') ?? null,
                'entity_id' =>  Auth::user()->entity->id,
                'mobile' => $request->input('mobile') ?? null,
                'description' => $request->input('description') ?? null,
                'account_type' => $accountType,
            ]);
              return $this->returnSuccessMessage( 'breanch Account created successfully',  200);


        } catch (\Exception $e) {

            return $this->returnError($e->getCode(), $e->getMessage());
        }
    }

    public function updateBrancheAcount(Request $request, $id){

        try {

           $request->validate([
                'name' => 'string|max:255',
                'mobile' => 'nullable|string|size:9',
                'description' => 'nullable|string|max:1000',
                'category_id' => 'required',
                'currency_id' => 'nullable',
            ]);

            $category = Category::find($request['category_id']);
            $accountType = $category->category_type;
            // mobile شرط وجود الموبايل فقط للحسابات المدينة أو الدائنة
            if (in_array($accountType, [Account::PAYABLE, Account::RECEIVABLE]) && empty($request['mobile'])) {
                return $this->returnError('mobile', 'Mobile is required for this category type.');

            }
            $account = Account::find($id);
            if (!$account) {
                return $this->returnError('account', 'Account not found.');
            }

            $account->update([
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'currency_id' => $request->input('currency_id') ?? null,
                'entity_id' =>  Auth::user()->entity->id,
                'mobile' => $request->input('mobile') ?? null,
                'description' => $request->input('description') ?? null,
                'account_type' => $accountType,]);

              return $this->returnSuccessMessage( 'breanch Account updated successfully',  200);
        } catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }

    }


    public function  deleteBrancheAcount($id){

        try {

            $accountExists = DB::table('ifrs_accounts')->where('id', $id)->exists();

            if (!$accountExists) {
                return $this->returnError('account', 'Account not found.');
            }

            // حذف الحساب مباشرة من قاعدة البيانات
            DB::table('ifrs_accounts')->where('id', $id)->delete();

            return $this->returnSuccessMessage('Account deleted successfully', 200);
            }
        catch (\Exception $e) {
            return $this->returnError($e->getCode(), $e->getMessage());
        }
    }
 }

