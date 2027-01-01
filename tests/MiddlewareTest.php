<?php

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Limenet\LaravelAdminer\Tests\FakeUserProvider;

beforeEach(function (): void {
    fakeAdminer();

    Route::get('/login', fn (): string => 'login')->name('login');
});

function user(int $id = 1): GenericUser
{
    return new GenericUser(['id' => $id]);
}

describe('default middleware', function (): void {
    it('redirects guests to the login page', function (string $method): void {
        $this->call($method, '/adminer')->assertRedirect('/login');
    })->with(['GET', 'POST']);

    it('rejects guests asking for JSON', function (): void {
        $this->getJson('/adminer')->assertUnauthorized();
    });

    it('rejects every user until the gate is defined', function (string $method): void {
        $this->actingAs(user())->call($method, '/adminer')->assertForbidden();
    })->with(['GET', 'POST']);

    it('lets in only the users allowed by the gate', function (string $method): void {
        Gate::define('use-adminer', fn (GenericUser $user): bool => $user->getAuthIdentifier() === 1);

        $this->actingAs(user(2))->call($method, '/adminer')->assertForbidden();
        $this->actingAs(user())->call($method, '/adminer')->assertOk()->assertSee('adminer reached');
    })->with(['GET', 'POST']);

    it('recognizes users by their session cookie', function (): void {
        Gate::define('use-adminer', fn (GenericUser $user): bool => true);
        Auth::provider('fake', fn (): FakeUserProvider => new FakeUserProvider);
        config()->set('auth.providers.users', ['driver' => 'fake']);
        config()->set('session.driver', 'file');

        Route::middleware('web')->get('/log-me-in', function (): string {
            Auth::loginUsingId(1);

            return 'logged in';
        });

        $cookie = config('session.cookie');
        $session = $this->get('/log-me-in')->assertOk()->getCookie($cookie)->getValue();

        // Forget the user, so that only the cookie can identify them
        Auth::forgetGuards();
        session()->forgetDrivers();
        app()->forgetInstance('session.store');

        $this->get('/adminer')->assertRedirect('/login');
        Auth::forgetGuards();
        $this->withCookie($cookie, $session)->get('/adminer')->assertOk()->assertSee('adminer reached');
    });
});

describe('custom middleware', function (): void {
    // The route is already registered here, so these tests also cover middleware configured at runtime

    it('accepts a single middleware', function (): void {
        Route::aliasMiddleware('deny', DenyAccess::class);
        config()->set('adminer.middleware', 'deny');

        $this->actingAs(user())->get('/adminer')->assertForbidden();
    });

    it('accepts a middleware group', function (): void {
        Route::middlewareGroup('adminer', [DenyAccess::class]);
        config()->set('adminer.middleware', 'adminer');

        $this->actingAs(user())->get('/adminer')->assertForbidden();
    });

    it('applies every middleware in a list', function (): void {
        config()->set('adminer.middleware', ['auth', DenyAccess::class]);

        $this->get('/adminer')->assertRedirect('/login');
        $this->actingAs(user())->get('/adminer')->assertForbidden();
    });

    it('can be turned off with an empty list', function (): void {
        config()->set('adminer.middleware', []);

        $this->get('/adminer')->assertOk();
    });

    it('refuses empty values', function (mixed $middleware): void {
        config()->set('adminer.middleware', $middleware);

        $this->get('/adminer')->assertInternalServerError()->assertDontSee('adminer reached');
    })->with([
        'null' => [null],
        'empty string' => [''],
        'blank string' => [' '],
        'null in a list' => [['auth', null]],
        'empty string in a list' => [['']],
    ]);

    it('does not break route:list when refusing empty values', function (): void {
        config()->set('adminer.middleware');

        $this->artisan('route:list')->assertSuccessful();
    });
});

class DenyAccess
{
    public function handle(): never
    {
        abort(403);
    }
}
