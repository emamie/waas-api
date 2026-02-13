<?php

namespace Emamie\Trader\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;

class Site extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    /**
     * Create a new model instance.
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('trader.database.connection', 'pgsql');
    }

    /**
     * Disable auto-incrementing as UUIDs are not auto-incremented
     */
    public $incrementing = false;

    /**
     * Set the key type to 'string' since UUIDs are strings
     */
    protected $keyType = 'string';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'trader_sites';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'domain',
        'owner_id',
        'site_title',
        'main_slogan',
        'sub_slogan',
        'logo',
        'primary_color',
        'primary_complementary_color',
        'secondary_color',
        'secondary_complementary_color',
        'whatsapp_number',
        'admin_mobile',
        'is_main_domain',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_main_domain' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the owner that owns the site
     */
    public function owner()
    {
        return $this->belongsTo(config('trader.user_model', 'App\Models\User'), 'owner_id');
    }

    /**
     * Get all trades for this site
     */
    public function trades()
    {
        return $this->hasMany(Trade::class, 'site_id');
    }

    /**
     * Get the site funds for this site
     */
    public function siteFunds()
    {
        return $this->hasMany(\Emamie\Trader\Models\SiteFund::class, 'site_id');
    }

    /**
     * Check if this is the main domain
     */
    public function isMainDomain(): bool
    {
        return $this->is_main_domain === true;
    }

    /**
     * Get the logo URL based on request host
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }

        // If logo is already a full URL, return it
        if (filter_var($this->logo, FILTER_VALIDATE_URL)) {
            return $this->logo;
        }

        // Build URL based on request host (if available) or site domain
        $request = request();
        
        if ($request) {
            $scheme = $request->getScheme(); // http or https
            $host = $request->getHost();
            $port = $request->getPort();
            
            // Build base URL from request
            $baseUrl = $scheme . '://' . $host;
            if ($port && !in_array($port, [80, 443])) {
                $baseUrl .= ':' . $port;
            }
        } else {
            // Fallback to site domain if request is not available
            $scheme = 'http';
            $domain = $this->domain;
            
            // Parse domain to extract host and port
            $parsedDomain = parse_url('http://' . $domain);
            $host = $parsedDomain['host'] ?? $domain;
            $port = $parsedDomain['port'] ?? null;
            
            $baseUrl = $scheme . '://' . $host;
            if ($port && !in_array($port, [80, 443])) {
                $baseUrl .= ':' . $port;
            }
        }
        
        // Return full URL with storage path
        return $baseUrl . '/storage/' . $this->logo;
    }
}

