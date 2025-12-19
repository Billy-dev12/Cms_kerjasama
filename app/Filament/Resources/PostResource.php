<?php

namespace App\Filament\Resources;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Tables\Columns\BadgeColumn;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // KONTEN UTAMA
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(string $operation, $state, \Filament\Forms\Set $set) => $operation !== 'edit' ? $set('slug', Str::slug($state)) : null)
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('excerpt') // Untuk Ringkasan
                    ->maxLength(255)
                    ->rows(4)
                    ->columnSpanFull(),

                RichEditor::make('content') // Editor Kaya (WYSIWYG)
                    ->required()
                    ->label('Isi Postingan')
                    ->columnSpanFull(),

                // --- METADATA (Kolom di kanan/kiri) ---

                // Relasi Kategori
                Select::make('category_id')
                    ->relationship('category', 'name') // Ambil data 'name' dari model 'category'
                    ->required()
                    ->label('Kategori'),

                // ID Penulis (DIISI OTOMATIS OLEH ADMIN YANG SEDANG LOGIN)
                Hidden::make('author_id')
                    ->default(auth()->id())
                    ->required(),

                // Status Postingan
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbitkan',
                    ])
                    ->required()
                    ->default('draft'),

                DateTimePicker::make('published_at')
                    ->label('Jadwal Terbit')
                    ->nullable(),

                // Gambar Unggulan (Featured Image)
                FileUpload::make('featured_image')
                    ->disk('public_uploads') 
                    ->directory('images/posts') // Di dalam folder images/posts
                    ->image()// Memungkinkan crop dan edit
                    ->label('Gambar Unggulan')
            ])->columns(2); // Membagi form menjadi 2 kolom
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')->label('Gambar'),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Kategori')->sortable(), // Menampilkan nama kategori
                TextColumn::make('author.name')->label('Penulis'), // Menampilkan nama penulis

                // Kolom Status (dengan warna)
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        default => 'secondary',
                    }),

                TextColumn::make('published_at')->dateTime()->label('Terbit'),
                TextColumn::make('created_at')->date()->label('Dibuat'),

            ])
            ->filters([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
