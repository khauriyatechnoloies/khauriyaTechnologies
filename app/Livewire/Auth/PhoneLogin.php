<?php



namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Kreait\Firebase\Factory;

class PhoneLogin extends Component
{
    public $phone;
    public $otp;
    public $name;
    public $step = 1; // 1=phone, 2=otp, 3=name

    protected $listeners = ['firebaseVerified'];

    public function sendOtp()
    {
        $this->validate([
            'phone' => 'required|digits:10'
        ]);

        $this->dispatch('sendFirebaseOtp', phone: '+91' . $this->phone);

        $this->step = 2;
    }

    public function firebaseVerified($token)
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase_credentials.json'));

        $auth = $factory->createAuth();

        $verifiedIdToken = $auth->verifyIdToken($token);
        $uid = $verifiedIdToken->claims()->get('sub');

        $firebaseUser = $auth->getUser($uid);

        $phone = str_replace('+91', '', $firebaseUser->phoneNumber);

        $existingUser = User::where('phone', $phone)->first();

        if ($existingUser) {
            Auth::login($existingUser);
            return redirect('/home');
        }

        $this->step = 3;
    }

    public function createAccount()
    {
        $this->validate([
            'name' => 'required|min:3'
        ]);

        $user = User::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'password' => bcrypt(uniqid())
        ]);

        Auth::login($user);

        return redirect('/home');
    }

    public function render()
    {
        return view('livewire.auth.phone-login');
    }
}
