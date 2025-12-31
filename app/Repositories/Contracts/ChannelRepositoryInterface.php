<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface ChannelRepositoryInterface {
    public function getAllChannels(Request $request);
    public function getOrFailChannelById(string $channel_id);
    public function createChannel(array $data);
    public function updateChannel(string $channel_id, array $data);
    public function deleteChannel(string $channel_id);
}