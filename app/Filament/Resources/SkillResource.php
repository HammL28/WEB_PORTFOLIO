<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// IMPORT KOMPONEN YANG VALID DI FILAMENT V3
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Skills';

    protected static ?string $pluralModelLabel = 'Skills';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('skill_name')
                    ->label('Nama Keahlian')
                    ->placeholder('Contoh: Laravel, Bootstrap, DLL')
                    ->required()
                    ->maxLength(255),

                // SOLUSI: Mengganti Slider dengan TextInput berbasis angka (1-100)
                TextInput::make('proficiency_level')
                    ->label('Persentase Keahlian (%)')
                    ->placeholder('Masukkan angka 1 - 100')
                    ->numeric() // Memastikan input hanya menerima angka
                    ->minValue(1)
                    ->maxValue(100)
                    ->required()
                    ->hint('Masukkan angka rentang 1 sampai 100 untuk grafik portfolio'),

                Select::make('category')
                    ->options([
                        'Frontend' => 'Frontend',
                        'Backend' => 'Backend',
                        'Database' => 'Database',
                        'DevOps' => 'DevOps',
                        'Mobile' => 'Mobile',
                        'UI/UX' => 'UI/UX',
                        'Tools' => 'Tools',
                        'Other' => 'Other',
                    ])
                    ->searchable()
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('skill_name')
                    ->label('Nama Keahlian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('proficiency_level')
                    ->label('Tingkat Keahlian')
                    ->sortable()
                    ->alignCenter()
                    ->formatStateUsing(fn (string $state): string => "{$state}%")
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 85 => 'success',
                        $state >= 70 => 'warning',
                        $state >= 50 => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\BadgeColumn::make('category'),

                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Frontend' => 'Frontend',
                        'Backend' => 'Backend',
                        'Database' => 'Database',
                        'DevOps' => 'DevOps',
                        'Mobile' => 'Mobile',
                        'UI/UX' => 'UI/UX',
                        'Tools' => 'Tools',
                        'Other' => 'Other',
                    ]),

            ])
            ->actions([

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([

                Tables\Actions\DeleteBulkAction::make(),

            ])
            ->defaultSort('skill_name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSkills::route('/'),
            'create' => Pages\CreateSkill::route('/create'),
            'edit' => Pages\EditSkill::route('/{record}/edit'),
        ];
    }
}