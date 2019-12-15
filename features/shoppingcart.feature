Feature: If I open the home page I should see shopping cart contents

  Scenario: If no cart has been specified I should see the default cart contents
    Given I open the default shopping cart
    Then I should see a shopping cart
    And It should contain a Macbook and accessories

  Scenario: If a cart has been specified I should see the contents of that cart
    Given I open a new shopping cart
    Then I should see a shopping cart
    And It should be empty
