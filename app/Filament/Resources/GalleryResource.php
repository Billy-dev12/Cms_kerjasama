<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Resources\GalleryResource\RelationManagers;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Judul Album Galeri')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(string $operation, $state, \Filament\Forms\Set $set) => $operation !== 'edit' ? $set('slug', Str::slug($state)) : null),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Section::make('Daftar Foto Album')
                    ->description('Tambahkan dan kelola foto-foto satu per satu.')
                    ->schema([
                        Repeater::make('images') // Terhubung ke relasi images()
                            ->relationship() // Ini otomatis menggunakan relasi HasMany
                            ->label('Foto-Foto dalam Album')
                            ->schema([
                                FileUpload::make('path') // Menyimpan path di kolom 'path'
                                    ->label('File Foto')
                                    ->disk('public_uploads')
                                    ->directory('images/galleries')
                                    ->image()
                                    ->required(),

                                TextInput::make('caption') // Keterangan opsional untuk foto
                                    ->label('Keterangan Foto (Caption)')
                            ])
                            ->grid(2) // Tampilkan 2 kolom Repeater item
                            ->defaultItems(1)
                            ->orderable() // Admin bisa mengatur urutan
                            ->columnSpanFull()
                    ])->columnSpanFull()
            ]);
    }// JANGAN LUPA IMPORT INI

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                // Kolom ini akan menggunakan hasil hitungan dari query utama
                TextColumn::make('images_count')
                    ->label('Jumlah Foto')
                    ->counts('images') // Memberi tahu Filament untuk menggunakan relasi 'images'
                    ->sortable()
                    ->badge(), // (Opsional: agar terlihat seperti badge/lencana)
            ])
            ->filters([
                // (filter jika ada)
            ])
            ->actions([
                // (actions jika ada)
            ])
            ->bulkActions([
                // (bulk actions jika ada)
            ])

            // >>> BARIS INI KUNCI UTAMA AGAR HITUNGAN FOTO BENAR DAN EFISIEN <<<
            ->modifyQueryUsing(fn(Builder $query) => $query->withCount('images'));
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
