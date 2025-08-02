<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $subject
 * @property string $content
 * @property int $user_id
 * @property bool $status
 * @property User $user
 */
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'content' => $this->content,
            'created_by_name' => $this->user->name,
            'created_by_email' => $this->user->email_address,
            'status' => ! $this->status ? 'Open' : 'Closed',
        ];
    }
}
