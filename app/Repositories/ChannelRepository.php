<?php

namespace App\Repositories;

use App\Models\Channel;
use App\Repositories\Contracts\ChannelRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChannelRepository implements ChannelRepositoryInterface {

    public function getAllChannels(Request $request) {
        $query = Channel::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('slug', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailChannelById(string $channel_id) {
        return Channel::findOrFail($channel_id);
    }

    public function createChannel(array $data) {
        $data['id'] = (string) Str::uuid();
        return Channel::create($data);
    }

    public function updateChannel(string $channel_id, array $data) {
        $channel = Channel::findOrFail($channel_id);
        $channel->update($data);
        return $channel;
    }

    public function deleteChannel(string $channel_id) {
        $channel = Channel::findOrFail($channel_id);
        $channel->delete();
    }
}