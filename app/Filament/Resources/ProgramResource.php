<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Filament\Resources\ProgramResource\RelationManagers;
use App\Models\Program;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Tabs;
use Illuminate\Support\Str;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Program Content')
                    ->tabs([
                        Tabs\Tab::make('Informasi Dasar & Konten')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('Nama Program (Judul Utama)')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(string $operation, $state, \Filament\Forms\Set $set) => $operation !== 'edit' ? $set('slug', Str::slug($state)) : null),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),

                                RichEditor::make('description')
                                    ->required()
                                    ->label('Konten Utama & Deskripsi Program')
                                    ->columnSpanFull(),

                                FileUpload::make('featured_image')
                                    ->disk('public_uploads') // Gunakan disk yang sudah kita perbaiki
                                    ->directory('images/programs')
                                    ->image()
                                    ->label('Gambar Program')
                                    ->columnSpanFull(),
                            ])->columns(2), // Atur layout di sini

                        Tabs\Tab::make('Detail List & Alur')
                            ->schema([
                                // Repeater untuk "Poin-Poin Manfaat"
                                Repeater::make('benefits')
                                    ->label('Poin-Poin Manfaat')
                                    ->schema([
                                        TextInput::make('value')
                                            ->label('Poin Manfaat')
                                            ->required(),
                                    ])
                                    ->defaultItems(3)
                                    ->collapsible()
                                    ->columnSpanFull(),

                                // Repeater untuk "Alur Program" (Daftar Bernomor)
                                Repeater::make('flow')
                                    ->label('Alur Program (Bernomor)')
                                    ->schema([
                                        TextInput::make('value')
                                            ->label('Langkah Alur')
                                            ->required(),
                                    ])
                                    ->defaultItems(5)
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                // ...
            ])
            ->bulkActions([
                // ...
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}
