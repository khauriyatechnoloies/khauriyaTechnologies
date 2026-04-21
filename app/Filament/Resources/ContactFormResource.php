<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactFormResource\Pages;
use App\Models\ContactForm;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ContactFormExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactFormResource extends Resource
{
    protected static ?string $model = ContactForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Forms';
    protected static ?string $navigationLabel = 'Contact Forms';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('student_name')
                    ->label('Student Name')
                    ->required(),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),

                Forms\Components\TextInput::make('contact_number')
                    ->label('Contact Number')
                    ->required(),

                Forms\Components\Select::make('course_interested')
                    ->label('Course Interested')
                    ->options(Course::pluck('title', 'title')->toArray())
                    ->searchable()
                    ->required()
                    ->placeholder('Select a course or choose Other'),



                Forms\Components\Textarea::make('message')
                    ->label('Message')
                    ->required()
                    ->rows(5),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'New',
                        'in_progress' => 'In Progress',
                        'closed' => 'Closed',
                    ])
                    ->default('new')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_name')->label('Name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('contact_number')->label('Phone'),
                TextColumn::make('course_interested')
                    ->label('Course'),
                TextColumn::make('message')->limit(50),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->getStateUsing(fn($record) => match ($record->status) {
                        'new' => 'New',
                        'in_progress' => 'In Progress',
                        'closed' => 'Closed',
                        default => $record->status,
                    })
                    ->colors([
                        'primary' => 'new',
                        'warning' => 'in_progress',
                        'success' => 'closed',
                    ])
                    ->sortable(),

                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Export Excel')
                        ->action(fn($records) => Excel::download(new ContactFormExport($records), 'contact_forms.xlsx')),

                    Tables\Actions\BulkAction::make('export_csv')
                        ->label('Export CSV')
                        ->action(fn($records) => Excel::download(new ContactFormExport($records), 'contact_forms.csv')),

                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Export PDF')
                        ->action(fn($records) => Pdf::loadView('exports.contact_forms', ['records' => $records])
                            ->download('contact_forms.pdf')),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactForms::route('/'),
            'create' => Pages\CreateContactForm::route('/create'),
            'edit' => Pages\EditContactForm::route('/{record}/edit'),
        ];
    }
}
