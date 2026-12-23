<?php

namespace KeihartOnline\JouwHoesjeApi\Enums;

// De volgorde is die van de knoppen op de website
enum SymbolEnum: string
{
    case HEART = '♥';
    case HEART_OUTLINE = '♡';
    case STAR = '★';
    case STAR_OUTLINE = '☆';
    case MOON = '☾';
    case CHECK = '✓';
    case SMILE = '☺';
    case SAD = '☹';
    case SUN = '☀';
    case FLOWER = '✿';
    case CROWN = '♛';
    case PAW = '🐾';
    case FLAME = '🔥';
    case BOLT = '⚡';
    case CLOVER = '🍀';
    case BUTTERFLY = '🦋';
    case BALLOON = '🎈';
    case GIFT = '🎁';
    case TROPHY = '🏆';
    case WINK = '😉';

    public static function characters(): string
    {
        return implode('', array_column(self::cases(), 'value'));
    }

    // Naam van het Tabler-icoon (secondnetwork/blade-tabler-icons)
    public function icon(): string
    {
        return match ($this) {
            self::HEART => 'heart-filled',
            self::HEART_OUTLINE => 'heart',
            self::STAR => 'star-filled',
            self::STAR_OUTLINE => 'star',
            self::MOON => 'moon-filled',
            self::CHECK => 'check',
            self::SMILE => 'mood-smile-filled',
            self::SAD => 'mood-sad-filled',
            self::SUN => 'sun-filled',
            self::FLOWER => 'flower-filled',
            self::CROWN => 'crown-filled',
            self::PAW => 'paw-filled',
            self::FLAME => 'flame-filled',
            self::BOLT => 'bolt-filled',
            self::CLOVER => 'clover-filled',
            self::BUTTERFLY => 'butterfly-filled',
            self::BALLOON => 'balloon-filled',
            self::GIFT => 'gift-filled',
            self::TROPHY => 'trophy-filled',
            self::WINK => 'mood-wink-filled',
        };
    }
}
