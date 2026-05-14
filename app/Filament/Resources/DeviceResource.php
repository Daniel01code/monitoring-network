<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DeviceResource\Pages;
use App\Models\Device;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;

class DeviceResource extends Resource
{
    protected static ?string $model = Device::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-server';
    
    protected static ?string $navigationLabel = 'Équipements';
    
    protected static ?string $pluralLabel = 'Équipements';
    
    protected static ?string $label = 'Équipement';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations générales')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Routeur Principal'),
                        
                        TextInput::make('type')
                            ->label('Type')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('router, switch, server, firewall, access_point'),
                        
                        TextInput::make('ip_address')
                            ->label('Adresse IP')
                            ->required()
                            ->ip()
                            ->unique(ignoreRecord: true)
                            ->placeholder('192.168.1.1'),
                        
                        TextInput::make('location')
                            ->label('Localisation')
                            ->maxLength(200)
                            ->placeholder('Salle serveur - Bâtiment A'),
                        
                        TextInput::make('vendor')
                            ->label('Fabricant / Modèle')
                            ->maxLength(100)
                            ->placeholder('Cisco ASR-1001'),
                    ])->columns(2),
                
                Section::make('Statut et surveillance')
                    ->schema([
                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'online' => 'En ligne',
                                'offline' => 'Hors ligne',
                                'warning' => 'Avertissement',
                                'maintenance' => 'Maintenance',
                            ])
                            ->required()
                            ->default('offline'),
                        
                        Toggle::make('is_critical')
                            ->label('Équipement critique')
                            ->default(false)
                            ->helperText('Les équipements critiques déclenchent des alertes prioritaires'),
                        
                        TextInput::make('snmp_community')
                            ->label('Communauté SNMP')
                            ->maxLength(100)
                            ->placeholder('public')
                            ->helperText('Optionnel pour la collecte SNMP'),
                        
                        TextInput::make('snmp_port')
                            ->label('Port SNMP')
                            ->numeric()
                            ->default(161),
                        
                        TextInput::make('firmware_version')
                            ->label('Version Firmware')
                            ->maxLength(50),
                    ])->columns(2),
                
                Section::make('Informations complémentaires')
                    ->schema([
                        \Filament\Forms\Components\DatePicker::make('installation_date')
                            ->label("Date d'installation"),
                        
                        \Filament\Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'router' => 'primary',
                        'switch' => 'success',
                        'server' => 'warning',
                        'firewall' => 'danger',
                        'access_point' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('IP copiée'),
                
                TextColumn::make('location')
                    ->label('Localisation')
                    ->searchable()
                    ->toggleable(),
                
                TextColumn::make('vendor')
                    ->label('Fabricant')
                    ->searchable()
                    ->toggleable(),
                
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'online',
                        'danger' => 'offline',
                        'warning' => 'warning',
                        'info' => 'maintenance',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'online' => 'En ligne',
                        'offline' => 'Hors ligne',
                        'warning' => 'Avertissement',
                        'maintenance' => 'Maintenance',
                        default => $state,
                    })
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'online' => 'En ligne',
                        'offline' => 'Hors ligne',
                        'warning' => 'Avertissement',
                        'maintenance' => 'Maintenance',
                    ]),
                
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'router' => 'Routeur',
                        'switch' => 'Switch',
                        'server' => 'Serveur',
                        'firewall' => 'Firewall',
                        'access_point' => 'Point d\'accès',
                        'storage' => 'Stockage',
                    ]),
                
                Tables\Filters\TernaryFilter::make('is_critical')
                    ->label('Équipement critique'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Nous ajouterons les relations plus tard
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDevices::route('/'),
            'create' => Pages\CreateDevice::route('/create'),
            'edit' => Pages\EditDevice::route('/{record}/edit'),
            'view' => Pages\ViewDevice::route('/{record}'),
        ];
    }
}