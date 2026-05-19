<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Core\Validator;

/**
 * Validator Test
 * 
 * Unit tests for the Validator class
 */
class ValidatorTest extends TestCase
{
    /**
     * Test required validation
     */
    public function testRequiredValidation(): void
    {
        $validator = Validator::make(
            ['name' => ''],
            ['name' => ['required']]
        );

        $this->assertFalse($validator->validate());
        $this->assertArrayHasKey('name', $validator->getErrors());
    }

    /**
     * Test required validation passes with value
     */
    public function testRequiredValidationPasses(): void
    {
        $validator = Validator::make(
            ['name' => 'Coke'],
            ['name' => ['required']]
        );

        $this->assertTrue($validator->validate());
        $this->assertEmpty($validator->getErrors());
    }

    /**
     * Test email validation
     */
    public function testEmailValidation(): void
    {
        $validator = Validator::make(
            ['email' => 'invalid-email'],
            ['email' => ['email']]
        );

        $this->assertFalse($validator->validate());
        $this->assertArrayHasKey('email', $validator->getErrors());
    }

    /**
     * Test valid email passes
     */
    public function testValidEmailPasses(): void
    {
        $validator = Validator::make(
            ['email' => 'user@example.com'],
            ['email' => ['email']]
        );

        $this->assertTrue($validator->validate());
    }

    /**
     * Test minimum length validation
     */
    public function testMinLengthValidation(): void
    {
        $validator = Validator::make(
            ['password' => 'short'],
            ['password' => ['min:6']]
        );

        $this->assertFalse($validator->validate());
    }

    /**
     * Test minimum numeric validation
     */
    public function testMinNumericValidation(): void
    {
        $validator = Validator::make(
            ['price' => 0.5],
            ['price' => ['min:1']]
        );

        $this->assertFalse($validator->validate());
    }

    /**
     * Test positive number validation
     */
    public function testPositiveValidation(): void
    {
        $validator = Validator::make(
            ['price' => -5],
            ['price' => ['positive']]
        );

        $this->assertFalse($validator->validate());
    }

    /**
     * Test positive number validation passes with positive value
     */
    public function testPositiveValidationPasses(): void
    {
        $validator = Validator::make(
            ['price' => 5.99],
            ['price' => ['positive']]
        );

        $this->assertTrue($validator->validate());
    }

    /**
     * Test non-negative validation
     */
    public function testNonNegativeValidation(): void
    {
        $validator = Validator::make(
            ['quantity' => -1],
            ['quantity' => ['nonnegative']]
        );

        $this->assertFalse($validator->validate());
    }

    /**
     * Test non-negative validation with zero
     */
    public function testNonNegativeWithZero(): void
    {
        $validator = Validator::make(
            ['quantity' => 0],
            ['quantity' => ['nonnegative']]
        );

        $this->assertTrue($validator->validate());
    }

    /**
     * Test integer validation
     */
    public function testIntegerValidation(): void
    {
        $validator = Validator::make(
            ['quantity' => 'not-an-integer'],
            ['quantity' => ['integer']]
        );

        $this->assertFalse($validator->validate());
    }

    /**
     * Test multiple validation rules
     */
    public function testMultipleRules(): void
    {
        $validator = Validator::make(
            [
                'name' => '',
                'price' => '-5',
                'quantity' => '-1'
            ],
            [
                'name' => ['required'],
                'price' => ['required', 'numeric', 'positive'],
                'quantity' => ['required', 'integer', 'nonnegative']
            ]
        );

        $this->assertFalse($validator->validate());
        $this->assertCount(1, $validator->getFieldErrors('name'));
        $this->assertCount(1, $validator->getFieldErrors('price'));
        $this->assertCount(1, $validator->getFieldErrors('quantity'));
    }

    /**
     * Test all validations pass
     */
    public function testAllValidationsPass(): void
    {
        $validator = Validator::make(
            [
                'name' => 'Coke',
                'price' => '3.99',
                'quantity_available' => '50'
            ],
            [
                'name' => ['required'],
                'price' => ['required', 'numeric', 'positive'],
                'quantity_available' => ['required', 'integer', 'nonnegative']
            ]
        );

        $this->assertTrue($validator->validate());
        $this->assertEmpty($validator->getErrors());
    }

    /**
     * Test get first error
     */
    public function testGetFirstError(): void
    {
        $validator = Validator::make(
            ['name' => ''],
            ['name' => ['required', 'min:3']]
        );

        $validator->validate();
        
        $this->assertEquals('The name field is required.', $validator->getFirstError('name'));
    }

    /**
     * Test has errors
     */
    public function testHasErrors(): void
    {
        $validator = Validator::make(
            ['name' => ''],
            ['name' => ['required']]
        );

        $validator->validate();
        
        $this->assertTrue($validator->hasErrors());
        $this->assertTrue($validator->hasErrors('name'));
    }
}
