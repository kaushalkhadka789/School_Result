<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Models\Exam;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Examination Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Exam Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(500)
                            ->rows(3),
                        Forms\Components\Select::make('course_id')
                            ->label('Course')
                            ->options(Course::where('is_active', true)->pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                        Forms\Components\Select::make('class_id')
                            ->label('Class')
                            ->options(SchoolClass::where('is_active', true)->get()->mapWithKeys(function ($class) {
                                return [$class->id => $class->name . ' - ' . $class->section];
                            }))
                            ->required()
                            ->searchable(),
                        Forms\Components\Select::make('teacher_id')
                            ->label('Teacher')
                            ->options(Teacher::with('user')->get()->pluck('user.name', 'id'))
                            ->required()
                            ->searchable(),
                    ])->columns(2),
                Forms\Components\Section::make('Exam Schedule')
                    ->schema([
                        Forms\Components\DatePicker::make('exam_date')
                            ->required(),
                        Forms\Components\TimePicker::make('start_time')
                            ->required(),
                        Forms\Components\TimePicker::make('end_time')
                            ->required(),
                        Forms\Components\Select::make('exam_type')
                            ->options([
                                'midterm' => 'Midterm',
                                'final' => 'Final',
                                'quiz' => 'Quiz',
                                'assignment' => 'Assignment',
                            ])
                            ->required(),
                    ])->columns(2),
                Forms\Components\Section::make('Marking Scheme')
                    ->schema([
                        Forms\Components\TextInput::make('total_marks')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->step(0.01),
                        Forms\Components\TextInput::make('passing_marks')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->step(0.01),
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publish Results')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('course.name')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('schoolClass.name')
                    ->label('Class')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('teacher.user.name')
                    ->label('Teacher')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('exam_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('exam_type')
                    ->colors([
                        'primary' => 'midterm',
                        'success' => 'final',
                        'warning' => 'quiz',
                        'secondary' => 'assignment',
                    ]),
                Tables\Columns\TextColumn::make('total_marks')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->label('Published'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('course_id')
                    ->label('Course')
                    ->options(Course::all()->pluck('name', 'id')),
                Tables\Filters\SelectFilter::make('exam_type')
                    ->options([
                        'midterm' => 'Midterm',
                        'final' => 'Final',
                        'quiz' => 'Quiz',
                        'assignment' => 'Assignment',
                    ]),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published Status'),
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
            'index' => Pages\ListExams::route('/'),
            'create' => Pages\CreateExam::route('/create'),
            'edit' => Pages\EditExam::route('/{record}/edit'),
        ];
    }
}
