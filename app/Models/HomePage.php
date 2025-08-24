<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homepage extends Model
{
    use HasFactory;

    protected $table = 'home';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'home_image_1',
        'home_heading_text',
        'home_paragraph_text',
        'services_heading_text',
        'services_paragraph_text',
        'card_1_image',
        'card_2_image',
        'card_3_image',
        'card_1_text_1',
        'card_1_text_2',
        'card_2_text_1',
        'card_2_text_2',
        'card_3_text_1',
        'card_3_text_2',
        'home_image_2',
        'home_image_heading_text',
        'home_image_paragraph_text',
        'carousel_1_image_1',
        'carousel_1_image_2',
        'carousel_1_image_3',
        'carousel_2_image_1',
        'carousel_2_image_2',
        'carousel_2_image_3',
        'carousel_2_image_4',
        'carousel_2_image_5',
        'carousel_2_image_6',
        'carousel_2_image_7',
        'carousel_2_image_8',
        'carousel_2_image_9',
        'carousel_2_image_10',
        'carousel_2_image_11',
        'carousel_2_image_12',
        'carousel_2_image_13',
        'carousel_2_image_14',
        'carousel_2_image_15',
    ];
}

