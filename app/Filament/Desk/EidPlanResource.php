<?php

namespace App\Filament\Desk;

use App\Filament\Desk\EidPlanResource\Pages;
use App\Models\EidPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EidPlanResource extends Resource
{
    protected static ?string $model = EidPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Eid';

    protected static ?string $modelLabel = 'Eid Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('plan_name')->label('Plan')->required()->maxLength(180),
                Forms\Components\Select::make('eid_name')->label('Eid')->options(['fitr' => 'Fitr', 'adha' => 'Adha'])->required(),
                Forms\Components\DatePicker::make('prayer_on')->label('Prayer'),
                Forms\Components\TextInput::make('masjid_name')->label('Masjid')->required()->maxLength(180),
                Forms\Components\TextInput::make('takbir_lead')->label('Takbir')->required()->maxLength(180),
                Forms\Components\TextInput::make('clothes')->label('Clothes')->required()->maxLength(180),
                Forms\Components\Toggle::make('meal_planned')->label('Meal planned'),
                Forms\Components\Textarea::make('note')->label('Family note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plan_name')->label('Plan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('eid_name')->label('Eid')->badge()->searchable(),
                Tables\Columns\TextColumn::make('prayer_on')->label('Prayer')->date()->sortable(),
                Tables\Columns\TextColumn::make('masjid_name')->label('Masjid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('takbir_lead')->label('Takbir')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clothes')->label('Clothes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('meal_planned')->label('Meal planned')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Family note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
