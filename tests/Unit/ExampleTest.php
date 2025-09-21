<?php

namespace Tests\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function testCreateNewToken()
    {
        // Mocking Auth facade
        $mockUser = (object)[
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com'
        ];

        Auth::shouldReceive('user')->once()->andReturn($mockUser);
        Auth::shouldReceive('factory')->once()->andReturnSelf();
        Auth::shouldReceive('getTTL')->once()->andReturn(60);

        // Mocking Response facade directly
        Response::shouldReceive('json')->once()->andReturn((object)[
            'access_token' => 'mocked_token',
            'token_type' => 'bearer',
            'expires_in' => 60 * 60,
            'user' => $mockUser
        ]);

        $controller = new \App\Http\Controllers\AuthController();
        $token = 'mocked_token';

        $response = $controller->createNewToken($token);

        // Assert the response
        $responseData = $response->getData(true);

        $this->assertEquals('mocked_token', $responseData['access_token']);
        $this->assertEquals('bearer', $responseData['token_type']);
        $this->assertEquals(60 * 60, $responseData['expires_in']);
        $this->assertEquals($mockUser, $responseData['user']);
    }
}