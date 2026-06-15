<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn; // Import komponen ImageColumn di sini

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Projects';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('project_title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('project_type')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('client_name')
                    ->maxLength(255),

                Forms\Components\TextInput::make('role')
                    ->required()
                    ->maxLength(255),

                Forms\Components\DatePicker::make('start_date')
                    ->required(),

                Forms\Components\DatePicker::make('end_date'),

                Forms\Components\Toggle::make('is_ongoing')
                    ->label('Masih Berjalan'),

                Forms\Components\Textarea::make('description')
                    ->required()
                    ->rows(4),

                Forms\Components\Textarea::make('technologies')
                    ->required()
                    ->helperText('Pisahkan dengan koma (Laravel, React, Tailwind)'),

                Forms\Components\TextInput::make('project_url')
                    ->url()
                    ->maxLength(255),

                Forms\Components\TextInput::make('github_url')
                    ->url()
                    ->maxLength(255),

                Forms\Components\FileUpload::make('thumbnail')
                    ->image()
                    ->directory('projects')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                
                // Menampilkan foto dengan ukuran persegi panjang yang lebih besar agar terlihat jelas
                ImageColumn::make('thumbnail')
                    ->label('Foto')
                    ->width(120)
                    ->height(70),

                Tables\Columns\TextColumn::make('project_title')
                    ->searchable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('project_type')
                    ->badge(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User'),

                Tables\Columns\IconColumn::make('is_ongoing')
                    ->boolean()
                    ->label('Ongoing'),

                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_ongoing'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}