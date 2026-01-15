<?php

namespace App\Filament\Admin\Resources;

use App\Models\Ticket;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ActionGroup;
use App\Filament\Admin\Resources\TicketResource\Pages;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;


class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nama')
                ->label('Nama Pelapor')
                ->required(),

            TextInput::make('nama_lab')
                ->label('Nama Lab')
                ->required(),

            TextInput::make('no_pc')
                ->label('No PC')
                ->required(),

            Select::make('jenis_kerusakan')
                ->options([
                    'Hardware' => 'Hardware',
                    'Software' => 'Software',
                    'Jaringan' => 'Jaringan',
                ])
                ->required(),

            Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(3),

            Select::make('status')
                ->label('Status')
                ->options([
                    'Pending' => 'Pending',
                    'Sedang Diperbaiki' => 'Sedang Diperbaiki',
                    'Selesai' => 'Selesai',
                ])
                ->required()
                ->reactive(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->label('Pelapor'),
                TextColumn::make('nama_lab')->label('Lab'),
                TextColumn::make('no_pc'),
                TextColumn::make('jenis_kerusakan'),
                TextColumn::make('status')->badge(),
            ])


            ->actions([
                ActionGroup::make([
                    Action::make('selesai')
                        ->label('Selesai')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->visible(fn($record) => $record->status !== 'Selesai')
                        ->action(
                            fn($record) =>
                            $record->update(['status' => 'Selesai'])
                        ),

                    EditAction::make(),
                    DeleteAction::make()->requiresConfirmation(),
                ])->dropdown(), // 👈 INI KUNCINYA
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit'   => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
