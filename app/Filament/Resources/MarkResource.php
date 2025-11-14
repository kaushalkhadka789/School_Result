<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarkResource\Pages;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Exam;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MarkResource extends Resource
{
    protected static ?string $model = Mark::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Examination Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Mark Information')
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->options(Student::with('user')->get()->mapWithKeys(function ($student) {
                                return [$student->id => $student->user->name . ' (' . $student->student_id . ')'];
                            }))
                            ->required()
                            ->searchable(),
                        Forms\Components\Select::make('exam_id')
                            ->label('Exam')
                            ->options(Exam::all()->pluck('title', 'id'))
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('marks_obtained')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->step(0.01)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                $totalMarks = $get('total_marks');
                                if ($totalMarks && $state !== null) {
                                    $percentage = ($state / $totalMarks) * 100;
                                    $set('percentage', round($percentage, 2));
                                    $set('grade', static::calculateGrade($percentage));
                                }
                            }),
                        Forms\Components\TextInput::make('total_marks')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->step(0.01)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                $marksObtained = $get('marks_obtained');
                                if ($marksObtained !== null && $state) {
                                    $percentage = ($marksObtained / $state) * 100;
                                    $set('percentage', round($percentage, 2));
                                    $set('grade', static::calculateGrade($percentage));
                                }
                            }),
                        Forms\Components\TextInput::make('percentage')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),
                        Forms\Components\TextInput::make('grade')
                            ->disabled()
                            ->dehydrated(),
                        Forms\Components\Toggle::make('is_absent')
                            ->label('Student Absent'),
                        Forms\Components\Textarea::make('remarks')
                            ->maxLength(500)
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('student.student_id')
                    ->label('Student ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('exam.title')
                    ->label('Exam')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('marks_obtained')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_marks')
                    ->sortable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('grade')
                    ->colors([
                        'success' => ['A+', 'A'],
                        'warning' => ['B+', 'B'],
                        'secondary' => ['C+', 'C'],
                        'danger' => ['F'],
                        'gray' => ['AB'],
                    ]),
                Tables\Columns\IconColumn::make('is_absent')
                    ->boolean()
                    ->label('Absent'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('exam_id')
                    ->label('Exam')
                    ->options(Exam::all()->pluck('title', 'id')),
                Tables\Filters\SelectFilter::make('grade')
                    ->options([
                        'A+' => 'A+',
                        'A' => 'A',
                        'B+' => 'B+',
                        'B' => 'B',
                        'C+' => 'C+',
                        'C' => 'C',
                        'F' => 'F',
                        'AB' => 'Absent',
                    ]),
                Tables\Filters\TernaryFilter::make('is_absent')
                    ->label('Absent Status'),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMarks::route('/'),
            'create' => Pages\CreateMark::route('/create'),
            'edit' => Pages\EditMark::route('/{record}/edit'),
        ];
    }

    protected static function calculateGrade(float $percentage): string
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        return 'F';
    }
}
