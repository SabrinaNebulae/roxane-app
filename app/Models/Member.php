<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $dolibarr_id
 * @property string|null $keycloak_id
 * @property string $status
 * @property string $nature
 * @property int|null $type_id
 * @property int|null $group_id
 * @property string|null $firstname
 * @property string|null $lastname
 * @property string $email
 * @property string|null $retzien_email
 * @property string|null $company
 * @property string|null $date_of_birth
 * @property string|null $address
 * @property string|null $zipcode
 * @property string|null $city
 * @property string|null $country
 * @property string|null $phone1
 * @property string|null $phone2
 * @property int $public_membership
 * @property string|null $website_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read string $full_name
 * @property-read \App\Models\MemberGroup|null $group
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\IspconfigMember> $ispconfigs
 * @property-read int|null $ispconfigs_count
 * @property-read \App\Models\Membership|null $lastActiveMembership
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ListmonkMember> $listmonkMembers
 * @property-read int|null $listmonk_members_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Membership> $memberships
 * @property-read int|null $memberships_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\NextCloudMember> $nextcloudAccounts
 * @property-read int|null $nextcloud_accounts_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MemberRenewalReminder> $renewalReminders
 * @property-read int|null $renewal_reminders_count
 * @property-read \App\Models\MemberType|null $type
 * @property-read \App\Models\User|null $user
 *
 * @method static \Database\Factories\MemberFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereCompany($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereDolibarrId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereFirstname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereKeycloakId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereLastname($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereNature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member wherePhone1($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member wherePhone2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member wherePublicMembership($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereRetzienEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereWebsiteUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member whereZipcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Member withoutTrashed()
 *
 * @mixin \Eloquent
 */
class Member extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'dolibarr_id',
        'keycloak_id',
        'status',
        'nature',
        'type_id',
        'group_id',
        'lastname',
        'firstname',
        'email',
        'company',
        'date_of_birth',
        'address',
        'zipcode',
        'city',
        'country',
        'phone1',
        'phone2',
        'public_membership',
        'website_url',
        'member_type',
        'retzien_email',
        'created_at',
    ];

    public static function getAttributeLabel(string $attribute): string
    {
        return __("members.fields.$attribute");
    }

    public static function extractRetzienEmail(string $rawEmails): ?string
    {
        return collect(explode(';', $rawEmails))
            ->map(fn (string $email) => trim($email))
            ->filter(fn (string $email) => str_ends_with($email, '@retzien.fr'))
            ->first();
    }

    public function routeNotificationForMail(): array
    {
        return collect(explode(';', $this->email))
            ->map(fn (string $email) => trim($email))
            ->filter(fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->values()
            ->all();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->firstname} {$this->lastname}";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(MemberType::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(MemberGroup::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function ispconfigs(): HasMany
    {
        return $this->hasMany(IspconfigMember::class, 'member_id');
    }

    public function nextcloudAccounts(): HasMany
    {
        return $this->hasMany(NextCloudMember::class, 'member_id');
    }

    public function listmonkMembers(): HasMany
    {
        return $this->hasMany(ListmonkMember::class, 'member_id');
    }

    public function renewalReminders(): HasMany
    {
        return $this->hasMany(MemberRenewalReminder::class);
    }

    public function lastActiveMembership(): HasOne
    {
        return $this->hasOne(Membership::class)->where('status', 'active')->latest();
    }

    public function lastMembership(): ?Membership
    {
        return $this->memberships()->where('status', 'active')->first();
    }

    public function hasService(string $serviceIdentifier): bool
    {
        $membership = $this->lastMembership();

        if ($membership === null) {
            return false;
        }

        return $membership->services()->where('identifier', $serviceIdentifier)->exists();
    }

    public function isExpired(): bool
    {
        $lastMembership = $this->lastMembership();

        if ($lastMembership === null) {
            return true;
        }

        return $lastMembership->status === 'expired' || $lastMembership->created_at->addMonths(1) < now();
    }
}
