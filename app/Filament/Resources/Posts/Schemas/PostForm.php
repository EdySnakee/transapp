<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Select::make('user_id')
                ->label('Autor')
                ->relationship('user', 'name')
                ->required()
                ->searchable(),
            Select::make('category_id')
                ->label('Categoría')
                ->relationship('category', 'name')
                ->searchable(),
            Select::make('tags')
                ->label('Etiquetas')
                ->relationship('tags', 'name')
                ->multiple()
                ->preload(),
            TextInput::make('title')
                ->label('Título')
                ->required(),
            TextInput::make('slug')
                ->label('Slug / URL')
                ->required(),
            Textarea::make('excerpt')
                ->label('Resumen / Extracto')
                ->columnSpanFull(),
            RichEditor::make('content')
                ->label('Contenido')
                ->required()
                ->columnSpanFull(),
            FileUpload::make('image')
                ->label('Imagen de portada')
                ->image()
                ->columnSpanFull(),
            Toggle::make('is_published')
                ->label('Publicado')
                ->required(),
            DateTimePicker::make('published_at')
                ->label('Fecha de publicación'),
        ]);
    }
}
