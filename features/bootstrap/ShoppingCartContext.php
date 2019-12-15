<?php

use Behat\Behat\Context\Context;
use Behat\Behat\Context\Environment\InitializedContextEnvironment;
use Behat\Behat\Hook\Scope\BeforeScenarioScope;
use Behat\MinkExtension\Context\MinkContext;

class ShoppingCartContext implements Context
{
    /**
     * @var MinkContext
     */
    private $minkContext;

    /**
     * @BeforeScenario
     *
     * @param BeforeScenarioScope $scope
     */
    public function gatherContexts(BeforeScenarioScope $scope)
    {
        /* @var InitializedContextEnvironment $environment */
        $environment = $scope->getEnvironment();
        $this->minkContext = $environment->getContext(MinkContext::class);
    }

    /**
     * @Given /^I open the default shopping cart$/
     */
    public function iOpenTheDefaultShoppingCart(): void
    {
        $this->minkContext->visit('/');
    }

    /**
     * @Given /^I open a new shopping cart$/
     */
    public function iOpenANewShoppingCart(): void
    {
        $this->minkContext->visit('/?cartid=2');
    }

    /**
     * @Then /^I should see a shopping cart$/
     */
    public function iShouldSeeAShoppingCart(): void
    {
        $this->minkContext->assertResponseStatus(200);
        $this->minkContext->assertPageContainsText('Product name');
        $this->minkContext->assertPageContainsText('Quantity');
        $this->minkContext->assertPageContainsText('Subtotal');
    }

    /**
     * @Given /^It should contain a Macbook and accessories$/
     */
    public function itShouldContainAMacbookAndAccessories(): void
    {
        $this->minkContext->assertPageContainsText('Apple MacBook Air');
        $this->minkContext->assertPageContainsText('Service: Take old product with us');
        $this->minkContext->assertPageContainsText('Service: Place and unpack');
        $this->minkContext->assertPageContainsText('Service: Have your product built-in');
        $this->minkContext->assertPageContainsText('Case Logic Sleeve');
    }

    /**
     * @Given /^It should be empty$/
     */
    public function itShouldBeEmpty(): void
    {
        $this->minkContext->assertElementNotContains('tbody', 'tr');
    }
}
