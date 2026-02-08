<?php

use Illuminate\Support\Facades\Route;
use Emamie\Trader\Http\Controllers\Proxy\AccountController;
use Emamie\Trader\Http\Controllers\Proxy\BotController;
use Emamie\Trader\Http\Controllers\Proxy\ApiInfoController;
use Emamie\Trader\Http\Controllers\Proxy\ETFController;
use Emamie\Trader\Http\Controllers\Proxy\MarketController;
use Emamie\Trader\Http\Middleware\ExtractBearerToken;
use Emamie\Trader\Http\Middleware\SysAdmin;

/*
|--------------------------------------------------------------------------
| OtoTrader API Proxy Routes
|--------------------------------------------------------------------------
|
| These routes act as an intermediary between the frontend and the
| external OtoTrader API (https://api.ototrader.ir/)
|
*/

Route::middleware(['api', ExtractBearerToken::class, SysAdmin::class])->prefix('api/v1/trader')->group(function () {
    
    // Account Routes
    Route::prefix('Account')->group(function () {
        Route::post('/Login', [AccountController::class, 'login']);
        Route::post('/LoginTwoFactor', [AccountController::class, 'loginTwoFactor']);
        Route::post('/Register', [AccountController::class, 'register']);
        Route::get('/GetProfile', [AccountController::class, 'getProfile']);
        Route::post('/EditProfile', [AccountController::class, 'editProfile']);
        Route::post('/ChangePassword', [AccountController::class, 'changePassword']);
        Route::post('/ForgotPassword', [AccountController::class, 'forgotPassword']);
        Route::post('/ResetPassword', [AccountController::class, 'resetPassword']);
        Route::get('/GetUserRoles', [AccountController::class, 'getUserRoles']);
    });

    // Bot Routes
    Route::prefix('Bot')->group(function () {
        Route::get('/SmartBotReport', [BotController::class, 'smartBotReport']);
        Route::get('/DashboardInfo', [BotController::class, 'dashboardInfo']);
        Route::get('/WalletBalance', [BotController::class, 'walletBalance']);
        Route::get('/AgentUsersInfo', [BotController::class, 'agentUsersInfo']);
        Route::get('/SmartBotTransaction', [BotController::class, 'smartBotTransaction']);
        Route::post('/InsertBot', [BotController::class, 'insertBot']);
        Route::post('/InsertSmartTrade', [BotController::class, 'insertSmartTrade']);
        Route::post('/InsertScalper', [BotController::class, 'insertScalper']);
        Route::post('/InsertSmartGrid', [BotController::class, 'insertSmartGrid']);
        Route::get('/SmartGridDetail', [BotController::class, 'smartGridDetail']);
        Route::post('/Simulate', [BotController::class, 'simulate']);
        Route::get('/UserTotalPNL', [BotController::class, 'userTotalPNL']);
        Route::get('/UserDailyTotalPNL', [BotController::class, 'userDailyTotalPNL']);
        Route::get('/SmartBotList', [BotController::class, 'smartBotList']);
        Route::get('/BotDailyPNL', [BotController::class, 'botDailyPNL']);
        Route::get('/BotTransactionList', [BotController::class, 'botTransactionList']);
        Route::get('/BotSuspendedList', [BotController::class, 'botSuspendedList']);
        Route::get('/BotOutOfRangeList', [BotController::class, 'botOutOfRangeList']);
        Route::post('/BotTransactionReport', [BotController::class, 'botTransactionReport']);
        Route::get('/BestBotList', [BotController::class, 'bestBotList']);
        Route::post('/GetBasketItems', [BotController::class, 'getBasketItems']);
        Route::post('/SetBasketBots', [BotController::class, 'setBasketBots']);
        Route::post('/GetBasketList', [BotController::class, 'getBasketList']);
        Route::post('/GetBasketBotList', [BotController::class, 'getBasketBotList']);
    });

    // ApiInfo Routes
    Route::prefix('ApiInfo')->group(function () {
        Route::post('/Insert', [ApiInfoController::class, 'insert']);
        Route::post('/Update', [ApiInfoController::class, 'update']);
        Route::get('/Get', [ApiInfoController::class, 'get']);
        Route::get('/GetWallet', [ApiInfoController::class, 'getWallet']);
    });

    // ETF Routes
    Route::prefix('ETF')->group(function () {
        Route::get('/List', [ETFController::class, 'list']);
        Route::post('/ETFInfo', [ETFController::class, 'etfInfo']);
        Route::post('/ETFInfoUpdate', [ETFController::class, 'etfInfoUpdate']);
        Route::get('/ETFAsset', [ETFController::class, 'etfAsset']);
        Route::post('/InvestorTransaction', [ETFController::class, 'investorTransaction']);
        Route::post('/GetHistory', [ETFController::class, 'getHistory']);
        Route::post('/DoSettlement', [ETFController::class, 'doSettlement']);
        Route::post('/GetSettlementList', [ETFController::class, 'getSettlementList']);
        Route::post('/SetPayment', [ETFController::class, 'setPayment']);
        Route::post('/GetPaymentList', [ETFController::class, 'getPaymentList']);
        Route::post('/CreateBill', [ETFController::class, 'createBill']);
        Route::get('/GetBill', [ETFController::class, 'getBill']);
        Route::get('/BillList', [ETFController::class, 'billList']);
    });

    // Market Routes
    Route::prefix('Market')->group(function () {
        Route::get('/MarketList', [MarketController::class, 'marketList']);
    });
});

