# EBD: Database Specification Component

To empower people's dreams and bring positive change to communities.

## A4: Conceptual Data Model

The goal of this Conceptual Data Model is to represent the key data entities and their relationships within the HiveFund crowdfunding platform. It aims to clarify how information about campaigns, users, organizations, contributions, administrators (and much more) is structured and interconnected to support the system’s data requirements, independent of implementation details.

### 1. Class diagram

> UML class diagram containing the classes, associations, multiplicity and roles.\
> For each class, the attributes, associations and constraints are included in the class diagram.

![ebd-hivefund.drawio](/docs/images/ebd/ebd-hivefund.drawio.png)



### 2. Additional Business Rules

> Business rules not present in UML are in this table.

| ID | Name | Description |
|----|------|-------------|
| BR01 | Account Deletion Anonymity | Upon account deletion public shared user data is kept, but turned anonymous. |
| BR02 | Campaign Goal and Deadline Lock | Once a campaign has received contributions, its goal and deadline cannot be edited, nor deleted. |
| BR03 | Contribution After Deletion Handling | If a campaign is removed, contributions remain visible in user histories but are marked as invalid. |
| BR04 | Contribution Deadline Constraint | A contribution date must be less than or equal to the campaign’s deadline date. |
| BR05 | Campaign Creator Comments | A campaign’s creator can comment on their own campaign. |
| BR06 | Campaign Creator Report Restriction | A campaign’s creator cannot report their own campaign. |
| BR07 | Campaign Creator Donation Restriction | A campaign's creator cannot donate to their own campaign. |
| BR08 | Ongoing Campaign Contribution Rule | Contributions can only be made to campaigns with status ‘ongoing’. |
| BR09 | Comment Requires Contribution | A comment can only be made by a user who has contributed at least once to the same campaign. |
| BR10 | Single Report per User per Campaign | A campaign can only be reported once by the same user. |
| BR11 | Campaign Photo Deadline Constraint | A photo in a campaign can be added or removed by the campaign owner only until the campaign’s deadline is reached. |
| BR12 | Campaign Update Contribution Requirement | A campaign update can be added by the campaign owner at any point after the campaign has received at least one contribution, even after the deadline is reached. |
| BR13 | Unique Notification per Event | A notification for a specific subject can only be received once unless the subject changes. |


---

## A5: Relational Schema, validation and schema refinement

The goal of this artifact is to create a Relational Schema based on the Conceptual Data Model, ensuring that all entities and relationships are properly represented as tables. Validation is performed to confirm that the schema is consistent, normalized, and supports the system’s data requirements.

### 1. Relational Schema

| Relation reference | Relation Compact Notation                                                                                                                                                                                                                                                                                                                                                     |
| ------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **R01**            | **account**(<ins>id</ins>, name **NN**, email **NN UK**, password **NN** , description, profile_picture_path, creation_date **NN DF** Today, status **NN CK** status in AccountStatus)                                                                                                                                                                    |
| **R02**            | **user**(<ins>id</ins> -> account, date_of_birth **NN CK** (date_of_birth >= '1900-01-01' AND date_of_birth <= Today))                                                                                                                                                                                                                                          |
| **R03**            | **organization**(<ins>id</ins> -> account, registration_number **UK**, contact_email **NN UK**, address, established_year **NN CK** established_year >= 1800, is_verified **NN DF** False, verified_year **CK** verified_year >= established_year)                                                                                                              |
| **R04**            | **admin**(<ins>id</ins> -> account)                                                                                                                                                                                                                                                                                                                                   |
| **R05**            | **category**(<ins>id</ins>, name **NN UK**)                                                                                                                                                                                                                                                                                                                                                  |
| **R06**            | **campaign**(<ins>id</ins>, id_user -> user **NN**, id_org -> organization, goal **NN CK** goal >= 50, title **NN**, description, amount_raised **NN DF** 0 CK amount_raised >= 0, creation_date **NN DF** Today, deadline_date **NN CK** deadline_date > creation_date, type **NN CK** type in CampaignType, status **NN CK** status in CampaignStatus, category -> category **NN**) |
| **R07**            | **favorite_organization**(<ins>id_user</ins> -> user, <ins>id_org</ins> -> organization)                                                                                                                                                                                                                                                                                      |
| **R08**            | **favorite_campaign**(<ins>id_user</ins> -> user, <ins>id_campaign</ins> -> campaign)                                                                                                                                                                                                                                                                                         |
| **R09**            | **campaign_update**(<ins>id</ins>, id_campaign -> campaign **NN**, title **NN**, message **NN**, update_date **NN DF** Today)                                                                                                                                                                                                                                                  |
| **R10**            | **photo**(<ins>id</ins>, id_campaign -> campaign, id_campaign_update -> campaign_update, path **NN**, **CK** (id_campaign IS NOT NULL OR id_campaign_update IS NOT NULL))                                                                                                                                                                                                                                |
| **R11**            | **contribution**(<ins>id</ins>, id_user -> user **NN**, id_campaign -> campaign, id_org -> organization, value **NN CK** value >= 5, transaction_date **NN DF** Today, payment_method **NN CK** payment_method in PaymentMethod, is_valid **NN DF** True, **CK** (id_campaign IS NOT NULL OR id_org IS NOT NULL))                                                                  |
| **R12**            | **comment**(<ins>id</ins>, id_user -> user **NN**, id_campaign -> campaign **NN**, message **NN**, creation_date **NN DF** Today, is_deleted **NN DF** False)                                                                                                                                                                                                                   |
| **R13**            | **report**(<ins>id</ins>, id_user -> user **NN**, id_campaign -> campaign **NN**, message **NN**, creation_date **NN DF** Today, resolved_date **CK** resolved_date >= creation_date)                                                                                                                                                                                              |
| **R14**            | **notification**(<ins>id</ins>, title **NN**, message **NN**, sent_date **NN DF** Today, is_read **NN DF** False)                                                                                                                                                                                                                                                               |
| **R15**            | **verification_notification**(<ins>id</ins> -> notification, id_org -> organization **NN**)                                                                                                                                                                                                                                                                                   |
| **R16**            | **contribution_notification**(<ins>id</ins> -> notification, id_user -> user **NN**, id_contribution -> contribution **NN**)                                                                                                                                                                                                                                                  |
| **R17**            | **comment_notification**(<ins>id</ins> -> notification, id_user -> user **NN**, id_comment -> comment **NN**)                                                                                                                                                                                                                                                                 |
| **R18**            | **goal_reached_notification**(<ins>id</ins> -> notification, id_campaign -> campaign **NN**)                                                                                                                                                                                                                                                                                  |
| **R19**            | **user_goal_reached_notification**(<ins>id_goal_notification</ins> -> goal_reached_notification, <ins>id_user</ins> -> user)                                                                                                                                                                                                                                                   |
| **R20**            | **favorite_new_notification**(<ins>id</ins> -> notification, id_campaign -> campaign **NN**)                                                                                                                                                                                                                                                                                  |
| **R21**            | **user_favorite_new_notification**(<ins>id_favorite_notification</ins> -> favorite_new_notification, <ins>id_user</ins> -> user)                                                                                                                                                                                                                                               |
| **R22**            | **birthday_notification**(<ins>id</ins> -> notification, id_campaign -> campaign **NN**)                                                                                                                                                                                                                                                                                      |
| **R23**            | **user_birthday_notification**(<ins>id_birthday_notification</ins> -> birthday_notification, <ins>id_user</ins> -> user)                                                                                                                                                                                                                                                       |
| **R24**            | **report_notification**(<ins>id</ins> -> notification, id_report -> report **NN**)                                                                                                                                                                                                                                                                                            |
| **R25**            | **admin_report_notification**(<ins>id_report_notification</ins> -> report_notification, <ins>id_admin</ins> -> admin)                                                                                                                                                                                                                                                          |
| **R26**            | **campaign_update_notification**(<ins>id</ins> -> notification, id_campaign_update -> campaign_update **NN**)                                                                                                                                                                                                                                                                  |
| **R27**            | **user_campaign_update_notification**(<ins>id_campaign_update_notification</ins> -> campaign_update_notification, <ins>id_user</ins> -> user)                                                                                                                                                                                                                                   |

To map the generalizations from the Class Diagram into the Relational Schema, we used the ER approach. It represents each subtype as a relation and a main relation for common attributes, avoiding excessive NULL values since each relation only stores the needed attributes for its subtype. This approach also maintains a clear separation of semantics between different roles (user, admin, organization) and types of notifications.

### 2. Domains

| Domain Name    | Domain Specification                                                                |
| -------------- | ----------------------------------------------------------------------------------- |
| Today          | DATE DEFAULT CURRENT_DATE                                                           |
| AccountStatus  | ENUM ('active', 'banned', 'deleted')                                                |
| CampaignType   | ENUM ('fundraiser', 'birthday')                                                     |
| CampaignStatus | ENUM ('ongoing', 'completed', 'deleted')                                            |
| PaymentMethod  | ENUM ('creditCard', 'debitCard', 'payPal', 'bankTransfer', 'applePay', 'googlePay') |



### 3. Schema validation

> To validate the Relational Schema obtained from the Conceptual Model, all functional dependencies are identified and the normalization of all relation schemas is accomplished.

| **TABLE R01** | account |
|---------------|---------|
| **Keys** | { id }, { email } |
| **Functional Dependencies:** |  |
| FD0101 | id → {name, email, password, description, profile_picture_path, creation_date, status} |
| FD0102 | email → {id, name, password, description, profile_picture_path, creation_date, status} |
| **NORMAL FORM** | BCNF |

> All functional dependencies have determinants that are candidate keys since id and email are both unique identifiers of the account. Since there are no other dependencies where the determinant is not a superkey, R01 satisfies BCNF.

| **TABLE R02** | user |
|---------------|------|
| **Keys** | { id } |
| **Functional Dependencies:**  |  |
| FD0201 | id → date_of_birth |
| **NORMAL FORM** | BCNF |

> The only non-trivial FD's left-hand side (id) is the relation’s primary key hence a superkey. Since every non-trivial FD has a determinant that is a superkey, R02 satisfies the BCNF.

| **TABLE R03** | organization |
| --------------|--------------|
| **Keys** | { id }, { registration_number}, { contact_email } |
| **Functional Dependencies:** |  |
| FD0301 | id → {registration_number, contact_email, address, established_year, is_verified, verified_year} |
| FD0302 | registration_number → {id, contact_email, address, established_year, is_verified, verified_year} |
| FD0303 | contact_email → {id, registration_number, address, established_year, is_verified, verified_year} |
| **NORMAL FORM** | BCNF |

> All listed non-trivial functional dependencies have determinants that are candidate keys, id, registration_number, and contact_email, each uniquely identify an organization row. Since every determinant is a superkey, there are no FDs that violate the BCNF condition. Therefore R03 is in BCNF.

| **TABLE R04** | admin |
|---------------|-------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R04 is inherently in BCNF.

| **TABLE R05** | category |
|---------------|----------|
| **Keys** | { id }, { name } |
| **Functional Dependencies:** |   |
| FD0501 | id -> {name}  |
| FD0502 | name -> {id}  |
| **NORMAL FORM** | BCNF |

> All functional dependencies have determinants that are candidate keys since id and name are both unique identifiers of the category. Since there are no other dependencies where the determinant is not a superkey, R05 satisfies BCNF.

| **TABLE R06** | campaign |
|---------------|----------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD0601 | id → {id_user, id_org, goal, title, description, amount_raised, creation_date, deadline_date, type, status, category} |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency in this relation has id as its determinant. The attribute id is the primary key of the relation, and therefore a superkey. Thus, R06 satisfies the BCNF condition.

| **TABLE R07** | favorite_organization |
|---------------|-----------------------|
| **Keys** | { id_user, id_org } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R07 is inherently in BCNF.

| **TABLE R08** | favorite_campaign |
|---------------|-------------------|
| **Keys** | { id_user, id_campaign } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R08 is inherently in BCNF.

| **TABLE R09** | campaign_update |
|---------------|-----------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD0901 | id → {id_campaign, title, message, update_date} |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency has id as its determinant. Since id is the primary key, the FD does not violate the BCNF condition. Therefore R09 is in BCNF.

| **TABLE R10** | photo |
|---------------|-------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1001 | id → {id_campaign, id_campaign_update, path} |
| **NORMAL FORM** | BCNF |

> There's a single non-trivial functional dependency which has id, the primary key, as determinant, which is a superkey. Hence R10 is in BCNF.

| **TABLE R11** | contribution |
|---------------|--------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1101 | id → {id_user, id_campaign, id_org, value, transaction_date, payment_method, is_valid} |
| **NORMAL FORM** | BCNF |

> The single non-trivial FD is determined by id, the relation’s primary key, so the determinant is a superkey and BCNF is satisfied. Therefore R11 is in BCNF.

| **TABLE R12** | comment |
|---------------|---------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1201 | id → {id_user, id_campaign, message, creation_date, is_deleted} |
| **NORMAL FORM** | BCNF |

> The only non-trivial FD has id as determinant and id is the primary key which also makes it a superkey. Thus R12 is in BCNF.

| **TABLE R13** | report |
|---------------|--------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1301 | id → {id_user, id_campaign, message, creation_date, resolved_date} |
| **NORMAL FORM** | BCNF |

> The non-trivial FD is determined by id, the primary key, so the determinant is a superkey and the BCNF condition holds. Therefore R13 is in BCNF.

| **TABLE R14** | notification |
|---------------|--------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1401 | id → {title, message, sent_date, is_read} |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency uses the primary key as determinant, which is a superkey. As a result, no FD violates BCNF. Hence R14 is in BCNF.

| **TABLE R15** | verification_notification |
|---------------|---------------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1501 | id → id_org |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency in this relation has id as its determinant. Since id is both the primary key and therefore a superkey, this dependency fully complies with the BCNF requirement that every determinant be a superkey. Hence, R15 is in BCNF.

| **TABLE R16** | contribution_notification |
|---------------|---------------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1601 | id → {id_user, id_contribution} |
| **NORMAL FORM** | BCNF |

> The only FD has a determinant (id) that is the primary key, as well as the super key, so it is not partial or transitive. Therefore, R16 is in BCNF.

| **TABLE R17** | comment_notification |
|---------------|----------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1701 | id → {id_user, id_comment} |
| **NORMAL FORM** | BCNF |

> The only non-trivial FD has a determinant id. Since id is both the primary key and a superkey, the determinant is a superkey. So every FD has a determinant superkey. Therefore, R17 is in BCNF.

| **TABLE R18** | goal_reached_notification |
|---------------|---------------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD1801 | id → id_campaign |
| **NORMAL FORM** | BCNF |

> The determinant of the only FD is the primary key, which makes it also a superkey. No determinant is not key, and no dependency violates BCNF. Thus, R18 is in BCNF.

| **TABLE R19** | user_goal_reached_notification |
|---------------|--------------------------------|
| **Keys** | { id_goal_notification, id_user } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R19 is inherently in BCNF.

| **TABLE R20** | favorite_new_notification |
|---------------|---------------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD2001 | id → id_campaign |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency has id as its determinant. Since id is the primary key of the relation and therefore a superkey, this dependency satisfies the BCNF condition that every determinant must be a superkey. Therefore, R20 is in BCNF.

| **TABLE R21** | user_favorite_new_notification |
|---------------|--------------------------------|
| **Keys** | { id_favorite_notification, id_user } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R21 is inherently in BCNF.

| **TABLE R22** | birthday_notification |
|---------------|-----------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD2201 | id → id_campaign |
| **NORMAL FORM** | BCNF |

> The only non-trivial FD in this relation has id as its determinant. Since id is the primary key and therefore a superkey, the BCNF condition that requires every determinant to be a superkey is fully satisfied. Hence, R22 is in BCNF.

| **TABLE R23** | user_birthday_notification |
|---------------|----------------------------|
| **Keys** | { id_birthday_notification, id_user } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R23 is inherently in BCNF.

| **TABLE R24** | report_notification |
|---------------|---------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD2401 | id → id_report |
| **NORMAL FORM** | BCNF |

> The only non-trivial functional dependency in this relation has id as its determinant. Since id is the primary key and therefore a superkey, this dependency satisfies the BCNF requirement that every determinant must be a superkey. Thus, R24 is in BCNF.

| **TABLE R25** | admin_report_notification |
|---------------|---------------------------|
| **Keys** | { id_report_notification, id_admin } |
| **Functional Dependencies:** |  |
| None |  |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R25 is inherently in BCNF.

| **TABLE R26** | campaign_update_notification |
|---------------|------------------------------|
| **Keys** | { id } |
| **Functional Dependencies:** |  |
| FD2601 | id → id_campaign_update |
| **NORMAL FORM** | BCNF |

> The single non-trivial FD is determined by id, the relation’s primary key, so the determinant is a superkey and BCNF is satisfied. Therefore R26 is in BCNF.

| **TABLE R27** | user_campaign_update_notification |
|---------------|-----------------------------------|
| **Keys** | { id_campaign_update_notification, id_user } |
| **Functional Dependencies:** |  |
| None |   |
| **NORMAL FORM** | BCNF |

> There are no functional dependencies, so R27 is inherently in BCNF.

---

## A6: Indexes, triggers, transactions and database population

The goal of this artifact is to set up and improve the database by adding Indexes, Triggers, and Transactions to keep the data accurate, consistent, and running efficiently. It also includes filling the database with sample data to test and check that everything works as intended.

### 1. Database Workload

> A study of the predicted system load (database load). Estimate of tuples at each relation.

| **Relation reference** | **Relation Name**                 | **Order of magnitude**  | **Estimated growth** |
| ---------------------- | --------------------------------- | ----------------------- | -------------------- |
| R01                    | account                           | 10k (tens of thousands) | 10 (tens)/day        |
| R02                    | user                              | 10k (tens of thousands) | 10 (tens)/day        |
| R03                    | organization                      | 100                     | 10/year              |
| R04                    | admin                             | 10                      | 1/year               |
| R05                    | category                          | 10 (tens)               | 1/year               |
| R06                    | campaign                          | 1k (thousands)          | 10/day               |
| R07                    | favorite_organization             | 1k                      | 1 (units)/day        |
| R08                    | favorite_campaign                 | 10k                     | 10 (tens)/day        |
| R09                    | campaign_update                   | 1k                      | 10/day               |
| R10                    | photo                             | 10k                     | 10 (tens)/day        |
| R11                    | contribution                      | 10k (tens of thousands) | 100 (hundreds)/day   |
| R12                    | comment                           | 1k (thousands)          | 10 (tens)/day        |
| R13                    | report                            | 100                     | 1/day                |
| R14                    | notification                      | 100k                    | 100 (hundreds)/day   |
| R15                    | verification_notification         | 100                     | 10/year              |
| R16                    | contribution_notification         | 10k (tens of thousands) | 100 (hundreds)/day   |
| R17                    | comment_notification              | 1k (thousands)          | 10 (tens)/day        |
| R18                    | goal_reached_notification         | 1k                      | 10/day               |
| R19                    | user_goal_reached_notification    | 10k                     | 100/day              |
| R20                    | favorite_new_notification         | 1k                      | 1 (units)/day        |
| R21                    | user_favorite_new_notification    | 10k                     | 10 (tens)/day        |
| R22                    | birthday_notification             | 100                     | 1/day                |
| R23                    | user_birthday_notification        | 100 (hundreds)          | 1 (units)/day        |
| R24                    | report_notification               | 100                     | 1/day                |
| R25                    | admin_report_notification         | 100 (hundreds)          | 1 (units)/day        |
| R26                    | campaign_update_notification      | 1k                      | 10/day               |
| R27                    | user_campaign_update_notification | 1k (thousands)          | 10 (tens)/day        |

### 2. Proposed Indices

#### 2.1. Performance Indices

> Indices proposed to improve performance of the identified queries.



| **Index** | IDX01 |
|-----------|-------|
| **Relation** | contribution_notification |
| **Attribute** | id_user |
| **Type** | B-tree |
| **Cardinality** | High |
| **Clustering** | No |
| **Justification** | Table 'contribution_notification' is frequently queried to retrieve notifications for a specific user related to their contributions. The filtering is done by exact match on id_user, and the B-tree index is the most suitable for this type of operation. Since id_user has a high cardinality, the values are distributed across many users, so there are no advantages in physically grouping the data. Therefore, even though the update frequency is low, clustering is not necessary, as the high cardinality negates its benefits.   |
| SQL code | |

``` sql
CREATE INDEX IDX_contribution_notification_user ON contribution_notification USING btree (id_user);
```

| **Index** | IDX02 |
|-----------|-------|
| **Relation** | campaign |
| **Attribute** | category |
| **Type** | B-tree |
| **Cardinality** | Medium |
| **Clustering** | Yes |
| **Justification** | Table 'campaign' is frequently queried to retrieve campaigns by category, filtering using exact matches. A B-tree index is ideal for this purpose. The category attribute has a medium cardinality, meaning there are many records per category value, which makes clustering advantageous. Given the low update frequency, clustering could be beneficial as it would group campaigns with the same category together, improving performance.  |
| `SQL code` | |

``` sql
CREATE INDEX IDX_campaign_category ON campaign USING btree (category); 
```

| **Index** | IDX03 |
|-----------|-------|
| **Relation** | contribution |
| **Attribute** | id_campaign |
| **Type** | B-tree |
| **Cardinality** | High |
| **Clustering** | No |
| **Justification** | Table 'contribution' is frequently queried to list all contributions for a specific campaign. Filtering by id_campaign is the most common operation in these queries. A B-tree index is ideal for this, as it efficiently handles exact match queries. Since id_campaign has a high cardinality, the values are distributed across many campaigns, meaning there are no advantages in physically grouping the data.  Although the update frequency is low, the high cardinality is the decivise factor in avoiding clustering. |
| `SQL code` |  |
``` sql
CREATE INDEX IDX_contribution_campaign ON contribution USING btree (id_campaign);
```


#### 2.2. Full-text Search Indices

> The system being developed must provide full-text search features supported by PostgreSQL. Thus, it is necessary to specify the fields where full-text search will be available and the associated setup, namely all necessary configurations, indexes definitions and other relevant details.

| **Index**         | IDX11                                                                                                                                                                                                                                                                  |
| ----------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Relation**      | campaign                                                                                                                                                                                                                                                               |
| **Attribute**     | title, description                                                                                                                                                                                                                                                     |
| **Type**          | GIN                                                                                                                                                                                                                                                                    |
| **Clustering**    | No                                                                                                                                                                                                                                                                     |
| **Justification** | Campaigns will be frequently searched for, given their title or description. So it is needed full-text search index to quickly fetch results of said search. GIN was chosen as index type since the campaign's title and description are not expected to change often. |
| `SQL code`        |                                                                                                                                                                                                                                                                        |

``` sql 
ALTER TABLE campaign
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION campaign_search_update()
RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.title), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
            );
    END IF;
 
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.title <> OLD.title OR NEW.description <> OLD.description) THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.title), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
           );
        END IF;
    END IF;
RETURN NEW;
END $$
LANGUAGE plpgsql;


CREATE TRIGGER campaign_search_update
BEFORE INSERT OR UPDATE ON campaign
FOR EACH ROW
EXECUTE PROCEDURE campaign_search_update();

CREATE INDEX campaign_search_idx ON campaign USING GIN (tsvectors); 
```



| **Index**         | IDX12                                                                                                                                                                                                                                                                                                                 |
| ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Relation**      | account                                                                                                                                                                                                                                                                                                               |
| **Attribute**     | name, description                                                                                                                                                                                                                                                                                                     |
| **Type**          | GIN                                                                                                                                                                                                                                                                                                                   |
| **Clustering**    | No                                                                                                                                                                                                                                                                                                                    |
| **Justification** | Users will frequently search for organization's accounts, and admins for user accounts, given their name and description. Therefore a full text-search index is needed in order to fasten fetching of results. GIN was chosen as index type since an account's name and description are not expected to change often. |
| `SQL code`        |                                                                                                                                                                                                                                                                                                                       |

``` sql 
ALTER TABLE account
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION account_search_update()
RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.name), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
            );
    END IF;
 
    IF TG_OP = 'UPDATE' THEN
         IF (NEW.name <> OLD.name OR NEW.description <> OLD.description) THEN
           NEW.tsvectors = (
             setweight(to_tsvector('english', NEW.name), 'A') ||
             setweight(to_tsvector('english', NEW.description), 'B')
           );
         END IF;
    END IF;
RETURN NEW;
END $$
LANGUAGE plpgsql;


CREATE TRIGGER account_search_update
BEFORE INSERT OR UPDATE ON account
FOR EACH ROW
EXECUTE PROCEDURE account_search_update();
 
CREATE INDEX account_search_idx ON account USING GIN (tsvectors); 
```

### 3. Triggers

> In this section,  several triggers were created to keep the data consistent and to automate some database tasks. These triggers make sure that updates and deletions are handled correctly and that related tables stay synchronized. They also help apply the rules of the system automatically, without needing manual changes.

| **Trigger** | TRIGGER01 - Deadline and Goal Lock |
|-------------|-----------|
| **Description** | After receiving contributions, the campaign's deadline and goal cannot be edited or deleted. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION prevent_campaign_edit_deadline_goal()
RETURNS TRIGGER AS
$BODY$
DECLARE
    has_contributions BOOLEAN;
BEGIN
    SELECT EXISTS (
        SELECT 1 FROM contribution WHERE id_campaign = OLD.id
    ) INTO has_contributions;

    IF has_contributions AND (
        NEW.goal IS DISTINCT FROM OLD.goal OR
        NEW.deadline_date IS DISTINCT FROM OLD.deadline_date
    ) THEN
        RAISE EXCEPTION 'Cannot modify goal or deadline_date for campaign % because it has already received contributions.', OLD.id;
    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE OR REPLACE TRIGGER prevent_campaign_edit
	BEFORE UPDATE ON campaign
	FOR EACH ROW
	EXECUTE FUNCTION prevent_campaign_edit_deadline_goal();
```

| **Trigger** | TRIGGER02 - Contribution Deadline Constraint |
|-------------|-----------|
| **Description** | A contribution's date must be less than or equal to the campaign's deadline date. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION check_contribution_date_before_deadline()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_deadline DATE;

BEGIN

    SELECT deadline_date INTO campaign_deadline
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_deadline IS NULL THEN
        RAISE EXCEPTION 'Campaign with ID % does not exist.', NEW.id_campaign;
    END IF;

    IF NEW.transaction_date > campaign_deadline THEN
        RAISE EXCEPTION 'Contribution date (%) cannot be after campaign deadline (%).', NEW.transaction_date, campaign_deadline;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_contribution_date_before_deadline
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION check_contribution_date_before_deadline();
```

| **Trigger** | TRIGGER03 - Campaign Creator Report Restriction |
|-------------|-----------|
| **Description** | A campaign's creator cannot report their own campaign. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION prevent_self_report()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_owner INTEGER;

BEGIN

    SELECT id_user INTO campaign_owner
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_owner = NEW.id_user THEN
        RAISE EXCEPTION 'A campaign creator % cannot report their own campaign (campaign_id=%).', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_report
    BEFORE INSERT ON report
    FOR EACH ROW
    EXECUTE FUNCTION prevent_self_report();
```

| **Trigger** | TRIGGER04 - Campaign Creator Contribution Restriction |
|-------------|-----------|
| **Description** | A campaign's creator cannot donate to their own campaign. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION prevent_self_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_owner INTEGER;

BEGIN

    SELECT id_user INTO campaign_owner
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_owner = NEW.id_user THEN
        RAISE EXCEPTION 'A campaign creator % cannot donate to their own campaign (campaign_id=%).', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_contribution
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION prevent_self_contribution();
```

| **Trigger** | TRIGGER05 - Contribution to Campaign Amount |
|-------------|-----------|
| **Description** | Update the total amount raised of a campaign when contribution is made. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION update_campaign_amount_after_contribution()
RETURNS TRIGGER AS
$BODY$
BEGIN

    IF TG_OP = 'INSERT' THEN
        UPDATE campaign
        SET amount_raised = amount_raised + NEW.value
        WHERE id = NEW.id_campaign;

    ELSIF TG_OP = 'DELETE' THEN
        UPDATE campaign
        SET amount_raised = amount_raised - OLD.value
        WHERE id = OLD.id_campaign;

    ELSIF TG_OP = 'UPDATE' AND NEW.value is DISTINCT FROM OLD.value THEN
        UPDATE campaign
        SET amount_raised = amount_raised - OLD.value + NEW.value
        WHERE id = NEW.id_campaign;
    
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER update_campaign_amount
    AFTER INSERT OR UPDATE OR DELETE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION update_campaign_amount_after_contribution();
```

| **Trigger** | TRIGGER06 - Comment Requires Contribution |
|-------------|-----------|
| **Description** | A comment can only be left by a user on a campaign after having contributed to it at least once. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION enforce_comment_requires_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    contribution_exists BOOLEAN;

BEGIN

    SELECT EXISTS (
        SELECT 1
        FROM contribution
        WHERE id_user = NEW.id_user
          AND id_campaign = NEW.id_campaign
          AND is_valid = TRUE
    ) INTO contribution_exists;

    IF NOT contribution_exists THEN
        RAISE EXCEPTION 'User % cannot comment on campaign % without contributing first.', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_comment_requires_contribution
    BEFORE INSERT ON comment
    FOR EACH ROW
    EXECUTE FUNCTION enforce_comment_requires_contribution();
```

| **Trigger** | TRIGGER07 - Single Report per User per Campaign |
|-------------|-----------|
| **Description** | A campaign can only be reported once per user. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION enforce_single_report_per_user()
RETURNS TRIGGER AS 
$BODY$
DECLARE
    existing_report BOOLEAN;

BEGIN

    SELECT EXISTS (
        SELECT 1
        FROM report
        WHERE id_user = NEW.id_user
          AND id_campaign = NEW.id_campaign
    ) INTO existing_report;

    IF existing_report THEN
        RAISE EXCEPTION 'User % has already reported campaign %.', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_single_report_per_user
    BEFORE INSERT ON report
    FOR EACH ROW
    EXECUTE FUNCTION enforce_single_report_per_user();
```

| **Trigger** | TRIGGER08 - Campaign Photo Deadline Constraint |
|-------------|-----------|
| **Description** | A photo for a campaign can be added or removed just until the campaign's deadline is reached. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION enforce_campaign_photo_deadline()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_deadline DATE;
    campaign_id INTEGER;

BEGIN

    campaign_id := COALESCE(NEW.id_campaign, OLD.id_campaign);

    SELECT deadline_date
    INTO campaign_deadline
    FROM campaign
    WHERE id = campaign_id;

    IF campaign_deadline IS NULL THEN
        RAISE EXCEPTION 'No campaign found for photo.';
    END IF;

    IF TG_OP = 'INSERT' THEN
        IF CURRENT_DATE > campaign_deadline THEN
            RAISE EXCEPTION 'Cannot add a photo after campaign % deadline (%).', campaign_id, campaign_deadline;
        END IF;

    ELSIF TG_OP = 'DELETE' THEN
        IF CURRENT_DATE > campaign_deadline THEN
            RAISE EXCEPTION 'Cannot remove a photo after campaign % deadline (%).', campaign_id, campaign_deadline;
        END IF;
    
    END IF;

    IF TG_OP = 'DELETE' THEN
        RETURN OLD;
    ELSE 
        RETURN NEW;
    END IF;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_campaign_photo_deadline
    BEFORE INSERT OR DELETE ON photo
    FOR EACH ROW
    EXECUTE FUNCTION enforce_campaign_photo_deadline();
```

| **Trigger** | TRIGGER09 - Campaign Update Contribution Requirement |
|-------------|-----------|
| **Description** | A campaign update can be added by the campaign owner at any point after the campaign has received at least one contribution, even after the deadline is reached. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION check_campaign_update_after_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    contribution_count INTEGER;

BEGIN

    SELECT COUNT(*)
    INTO contribution_count
    FROM contribution
    WHERE id_campaign = NEW.id_campaign
      AND is_valid = TRUE;

    IF contribution_count = 0 THEN
        RAISE EXCEPTION 'Cannot create campaign update for campaign % because it must have at least one contribution.', NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_campaign_update_after_contribution
    BEFORE INSERT ON campaign_update
    FOR EACH ROW
    EXECUTE FUNCTION check_campaign_update_after_contribution();
```

| **Trigger** | TRIGGER10 - Campaign Update and Campaign Photo Limit |
|-------------|-----------|
| **Description** | A campaign or campaign update cannot have more than 10 photos simultaneously. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION limit_number_photos()
RETURNS TRIGGER AS
$BODY$
DECLARE
    photo_count INTEGER;

BEGIN

    IF NEW.id_campaign IS NOT NULL THEN
        SELECT COUNT(*)
        INTO photo_count
        FROM photo
        WHERE id_campaign = NEW.id_campaign;

        IF photo_count >= 10 THEN
            RAISE EXCEPTION 'Campaign % already has % photos, cannot add more.', NEW.id_campaign, photo_count;
        END IF;
    END IF;

    IF NEW.id_campaign_update IS NOT NULL THEN
        SELECT COUNT(*)
        INTO photo_count
        FROM photo
        WHERE id_campaign_update = NEW.id_campaign_update;

        IF photo_count >= 10 THEN
            RAISE EXCEPTION 'Campaign update % already has % photos, cannot add more.', NEW.id_campaign_update, photo_count;
        END IF;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER limit_number_photos
    BEFORE INSERT ON photo
    FOR EACH ROW
    EXECUTE FUNCTION limit_number_photos();
```

| **Trigger** | TRIGGER11 - Ongoing Campaign Contribution Rule |
|-------------|-----------|
| **Description** | A campaign can only be donated to if it is 'ongoing'. |
| `SQL code` |  |

```sql
CREATE OR REPLACE FUNCTION check_campaign_ongoing_before_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE 
    campaign_status CampaignStatus;

BEGIN

    IF NEW.id_campaign IS NOT NULL THEN
        SELECT status
        INTO campaign_status
        FROM campaign
        WHERE id = NEW.id_campaign;

        IF campaign_status IS NULL THEN
            RAISE EXCEPTION 'Campaign % does not exist.', NEW.id_campaign;
        END IF;

        IF campaign_status <> 'ongoing' THEN
            RAISE EXCEPTION 'Cannot contribute to campaign % because its status is %. Only ongoing campaigns accept contributions.', NEW.id_campaign, campaign_status;
        END IF;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_campaign_ongoing_before_contribution
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION check_campaign_ongoing_before_contribution();
```

### 4. Transactions

> Transactions needed to assure the integrity of the data.



| SQL Reference        | TRAN01 - Campaign delete            |
| ------------------- | ----------------------------------- |
| Justification       | The deletion of campaigns is a process done in multiple transactions. In order to not have deduplicated code we are encapuslating its logic into a function, to be used by the other transactions. During the execution of this function, there can be insertions in the contribution table, meaning donations could be made to this to be deleted campaign. In order to prevent this we would set the the isolation level to serializable, as to run the transactions separately, if this were a transaction. |
| Isolation level     | Not applicable since it is a function, but it would be Serializable. |
| `Complete SQL Code` |                                     |

``` sql 
CREATE OR REPLACE FUNCTION delete_campaign_logic(campaignID INT)
RETURNS void AS $$

BEGIN 
    UPDATE contribution
    SET is_valid = FALSE
    WHERE id_campaign = campaignID
        AND id_campaign IN (SELECT id FROM campaign WHERE status = 'ongoing');

    UPDATE campaign
    SET title = 'deleted',
        description = 'deleted',
        status = 'deleted'
    WHERE id = campaignID;

    UPDATE campaign_update
    SET title = 'deleted',
        message = 'deleted'
    WHERE id_campaign = campaignID;

    DELETE FROM photo
    WHERE id_campaign = campaignID;

    DELETE FROM photo
    WHERE id_campaign_update IN (
        SELECT cu.id FROM campaign_update cu WHERE cu.id_campaign = campaignID
    );
END; $$
LANGUAGE plpgsql;
```



| SQL Reference       | TRAN02 - User delete                   |
| ------------------- | ----------------------------------- |
| Justification       |  During the current transaction, there can be donations made to a runnning campaign created by the user, which is in the process of deletion. In order to prevent inconsistent data, we set the isolation level to serializable, as to run the transactions separately. |
| Isolation level     | Serializable |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE; 

UPDATE account
SET name = 'deleted',
    email = CONCAT('deleted', id),
    password = 'deleted',
    description = 'deleted',
    profile_picture_path = NULL,
    status = 'deleted'
WHERE id = $id;

UPDATE users
SET date_of_birth = '1900-01-01'
WHERE id = $id;

SELECT delete_campaign_logic(id)
FROM campaign
WHERE id_user = $id;

COMMIT;
```


| SQL Reference       | TRAN03 - Organization delete        |
| ------------------- | ----------------------------------- |
| Justification       | In the middle of the current transaction, a campaign can be created in association to this to be deleted organization. In order to prevent this we set the the isolation level to serializable, as to run the transactions separately. |
| Isolation level     | Serializable |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE; 

UPDATE account
SET name = 'deleted',
    email = CONCAT('deleted', id),
    password = 'deleted', 
    description = 'deleted',
    profile_picture_path = NULL,
    status = 'deleted'
WHERE id = $id;

UPDATE organization
SET registration_number = NULL,
    contact_email = CONCAT('deleted', id),
    address = 'deleted',
    established_year = 1800
WHERE id = $id;

SELECT delete_campaign_logic(id)
FROM campaign 
WHERE id_org = $id AND status = 'ongoing';

COMMIT;
```



| SQL Reference       | TRAN04 - User ban                   |
| ------------------- | ----------------------------------- |
| Justification       |  During the current transaction, there can be donations made to a runnning campaign created by the user, which is in the process of being banned. In order to prevent inconsistent data, we set the isolation level to serializable, as to run the transactions separately. |
| Isolation level     | Serializable |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE; 

UPDATE account
SET status = 'banned'
WHERE id = $id;

SELECT delete_campaign_logic(id)
FROM campaign
WHERE id_user = $id and status = 'ongoing';

COMMIT;
```


| SQL Reference       | TRAN05 - Contribution Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  'New contribution to "' || c.title || '"' AS title,
  'A new contribution of ' || con.value ||' has been made to your campaign "' || c.title || '".' AS message
FROM campaign c
INNER JOIN contribution con on con.id_campaign = c.id
WHERE con.id = $id_contribution;

INSERT INTO contribution_notification (id, id_user, id_contribution)
SELECT currval('notification_id_seq'), cam.id_user, $id_contribution
FROM contribution c
INNER JOIN campaign cam ON c.id_campaign = cam.id
WHERE c.id = $id_contribution;

COMMIT;
```


| SQL Reference       | TRAN06 - Comment Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  'New comment to "' || c.title || '"' AS title,
  'A new comment by ' || acc.name ||' has been made to your campaign "' || c.title || '".' AS message
FROM account acc
INNER JOIN comment com ON com.id_user = acc.id
INNER JOIN campaign c on c.id = com.id_campaign
WHERE com.id = $id_comment;


INSERT INTO comment_notification (id, id_user, id_comment)
SELECT currval('notification_id_seq'), com.id_user, $id_comment
FROM account acc
INNER JOIN comment com ON com.id_user = acc.id
WHERE com.id = $id_comment;

COMMIT;
```




| SQL Reference       | TRAN07 - Verification Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  'Your Organization has been verified!' AS title,
  'Now ' || acc.name ||' is able to receive donations and be associated with campaigns.' AS message
FROM account acc
INNER JOIN organization org ON org.id = acc.id
WHERE org.id = $id_organization;


INSERT INTO verification_notification (id, id_org)
SELECT currval('notification_id_seq'), $id_organization;

COMMIT;
```




| SQL Reference       | TRAN08 - Goal Reached Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  '"' || c.title || '"' || ' has reached its goal!'  AS title,
  'You have reached your goal and raised ' || c.amount_raised ||' with the following campaign: "' || c.title || '".' AS message
FROM campaign c
WHERE c.id = $id_campaign;

INSERT INTO goal_reached_notification (id, id_campaign)
SELECT currval('notification_id_seq'), $id_campaign;

INSERT INTO user_goal_reached_notification (id_goal_notification, id_user)
SELECT currval('notification_id_seq'), id_user
FROM (
    SELECT con.id_user
    FROM contribution con
    WHERE con.id_campaign = $id_campaign

    UNION

    SELECT c.id_user
    FROM campaign c
    WHERE c.id = $id_campaign
);

COMMIT;
```


| SQL Reference       | TRAN09 - Campaign Update Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  'Update to "' || c.title || '"'  AS title,
  'A campaign you have funded has received an update. Check out what they have done with your funding.' AS message
FROM campaign c
INNER JOIN campaign_update cu ON cu.id_campaign = c.id 
WHERE cu.id = $id_campaign_update;

INSERT INTO campaign_update_notification (id, id_campaign_update)
SELECT currval('notification_id_seq'), $id_campaign_update;

INSERT INTO user_campaign_update_notification (id_campaign_update_notification, id_user)
SELECT currval('notification_id_seq'), acc.id
FROM contribution con
INNER JOIN account acc ON con.id_user = acc.id
INNER JOIN campaign c ON c.id = con.id_campaign
WHERE c.id = $id_campaign_update;

COMMIT;
```


| SQL Reference       | TRAN10 - New Campaign from Favorited Organization Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
  'New campaign to a favorited Organization!'  AS title,
  'Check out "' || c.title || '" which was newly created in association with ' || org_acc.name || '.' AS message
FROM campaign c
INNER JOIN account org_acc ON c.id_org = org_acc.id
WHERE c.id = $campaign_id;

INSERT INTO favorite_new_notification (id, id_campaign)
SELECT currval('notification_id_seq'), $campaign_id;

INSERT INTO user_favorite_new_notification (id_favorite_notification, id_user)
SELECT currval('notification_id_seq'), acc.id
FROM account acc
INNER JOIN favorite_organization fo ON fo.id_user = acc.id
INNER JOIN campaign c ON c.id = $campaign_id
WHERE c.id_org = fo.id_org;

COMMIT;
```



| SQL Reference       | TRAN11 - Report Notification  |
| ------------------- | ----------------------------------- |
| Justification       |  To maintain consistency, either all or none of this code must execute. The isolation level is set to Repeatable Read, because a concurrent transaction on the notification table could commit and update notification_id_seq, leading to inconsistent data being stored.  |
| Isolation level     |  Repeatable Read. |
| `Complete SQL Code` |                                     |

``` sql 
BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ; 

INSERT INTO notification (title, message)
SELECT
    '"'|| c.title || '" was reported.'  AS title,
    'Verify "' || c.title || '" which was reported by ' || acc.name ||'.' AS message
FROM report r
INNER JOIN campaign c ON c.id = r.id_campaign
INNER JOIN account acc ON acc.id = r.id_user
WHERE r.id = $report_id;

INSERT INTO report_notification (id, id_report)
SELECT currval('notification_id_seq'), $report_id;

INSERT INTO admin_report_notification (id_report_notification, id_admin)
SELECT currval('notification_id_seq'), a.id
FROM admin a;

COMMIT;
```

## Annex A. SQL Code

> The database scripts are included in this annex to the EBD component.
>
> The database creation script and the population script should be presented as separate elements. The creation script includes the code necessary to build (and rebuild) the database. The population script includes an amount of tuples suitable for testing and with plausible values for the fields of the database.
>
> The complete code of each script must be included in the group's git repository and links added here.

#### Database Scripts:
- [create.sql](https://gitlab.up.pt/lbaw/lbaw2526/lbaw25155/-/blob/ebd/databaseScripts/create.sql)
- [populate.sql](https://gitlab.up.pt/lbaw/lbaw2526/lbaw25155/-/blob/ebd/databaseScripts/populate.sql)

### A.1. Database schema

> The complete database creation script must be included here and also as a script in the repository.

``` sql
-- Drop old schema

DROP TABLE IF EXISTS user_campaign_update_notification CASCADE;
DROP TABLE IF EXISTS campaign_update_notification CASCADE;
DROP TABLE IF EXISTS admin_report_notification CASCADE;
DROP TABLE IF EXISTS report_notification CASCADE;
DROP TABLE IF EXISTS user_birthday_notification CASCADE;
DROP TABLE IF EXISTS birthday_notification CASCADE;
DROP TABLE IF EXISTS user_favorite_new_notification CASCADE;
DROP TABLE IF EXISTS favorite_new_notification CASCADE;
DROP TABLE IF EXISTS user_goal_reached_notification CASCADE;
DROP TABLE IF EXISTS goal_reached_notification CASCADE;
DROP TABLE IF EXISTS comment_notification CASCADE;
DROP TABLE IF EXISTS contribution_notification CASCADE;
DROP TABLE IF EXISTS verification_notification CASCADE;
DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS report CASCADE;
DROP TABLE IF EXISTS comment CASCADE;
DROP TABLE IF EXISTS contribution CASCADE;
DROP TABLE IF EXISTS photo CASCADE;
DROP TABLE IF EXISTS campaign_update CASCADE;
DROP TABLE IF EXISTS favorite_campaign CASCADE;
DROP TABLE IF EXISTS favorite_organization CASCADE;
DROP TABLE IF EXISTS campaign CASCADE;
DROP TABLE IF EXISTS category CASCADE;
DROP TABLE IF EXISTS admin CASCADE;
DROP TABLE IF EXISTS organization CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS account CASCADE;

DROP TYPE IF EXISTS PaymentMethod;
DROP TYPE IF EXISTS CampaignStatus;
DROP TYPE IF EXISTS CampaignType;
DROP TYPE IF EXISTS AccountStatus;


-- Types

CREATE TYPE AccountStatus AS ENUM ('active', 'banned', 'deleted');
CREATE TYPE CampaignType AS ENUM ('fundraiser', 'birthday');
CREATE TYPE CampaignStatus AS ENUM ('ongoing', 'completed', 'deleted');
CREATE TYPE PaymentMethod AS ENUM ('creditCard', 'debitCard', 'payPal', 'bankTransfer', 'applePay', 'googlePay');


--Tables

CREATE TABLE account (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT NOT NULL CONSTRAINT account_email_uk UNIQUE,
    password TEXT NOT NULL,
    description TEXT,
    profile_picture_path TEXT,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status AccountStatus NOT NULL 
);

CREATE TABLE users (
    id INTEGER PRIMARY KEY REFERENCES account(id) ON UPDATE CASCADE,
    date_of_birth DATE NOT NULL CONSTRAINT users_date_of_birth_ck CHECK (date_of_birth >= '1900-01-01' AND date_of_birth <= CURRENT_DATE)
);

CREATE TABLE organization (
    id INTEGER PRIMARY KEY REFERENCES account(id) ON UPDATE CASCADE,
    registration_number TEXT CONSTRAINT organization_registration_number_uk UNIQUE,
    contact_email TEXT NOT NULL CONSTRAINT organization_contact_email_uk UNIQUE,
    address TEXT,
    established_year INTEGER NOT NULL CONSTRAINT organization_established_year_ck CHECK (established_year > 1800),
    is_verified BOOLEAN NOT NULL DEFAULT FALSE,
    verified_year INTEGER CONSTRAINT organization_verified_year_ck CHECK (verified_year IS NULL OR verified_year >= established_year)
);

CREATE TABLE admin (
    id INTEGER PRIMARY KEY REFERENCES account(id) ON UPDATE CASCADE
);

CREATE TABLE category (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name TEXT NOT NULL CONSTRAINT category_name_uk UNIQUE
);

CREATE TABLE campaign (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_org INTEGER REFERENCES organization(id) ON UPDATE CASCADE,
    goal NUMERIC(10,2) NOT NULL CONSTRAINT campaign_goal_ck CHECK (goal >= 50),
    title TEXT NOT NULL,
    description TEXT,
    amount_raised NUMERIC(10,2) NOT NULL DEFAULT 0 CONSTRAINT campaign_amount_raised_ck CHECK (amount_raised >= 0),
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    deadline_date DATE NOT NULL CONSTRAINT campaign_deadline_date_ck CHECK (deadline_date > creation_date),
    type CampaignType NOT NULL,
    status CampaignStatus NOT NULL,
    category INTEGER NOT NULL REFERENCES category(id) ON UPDATE CASCADE
);

CREATE TABLE favorite_organization (
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_org INTEGER NOT NULL REFERENCES organization(id) ON UPDATE CASCADE,
    PRIMARY KEY(id_user, id_org)
);

CREATE TABLE favorite_campaign (
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE,
    PRIMARY KEY(id_user, id_campaign)
);

CREATE TABLE campaign_update (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE,
    title TEXT NOT NULL,
    message TEXT NOT NULL,
    update_Date DATE NOT NULL DEFAULT CURRENT_DATE
);

CREATE TABLE photo (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_campaign INTEGER REFERENCES campaign(id) ON UPDATE CASCADE,
    id_campaign_update INTEGER REFERENCES campaign_update(id) ON UPDATE CASCADE,
    path TEXT NOT NULL,
    CONSTRAINT photo_ck CHECK (id_campaign IS NOT NULL OR id_campaign_update IS NOT NULL )
);

CREATE TABLE contribution (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_campaign INTEGER REFERENCES campaign(id) ON UPDATE CASCADE,
    id_org INTEGER REFERENCES organization(id) ON UPDATE CASCADE,
    value NUMERIC(10,2) NOT NULL CONSTRAINT contribution_value_ck CHECK (value >= 5),
    transaction_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_Method PaymentMethod NOT NULL,
    is_valid BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT contribution_ck CHECK (id_campaign IS NOT NULL OR id_org IS NOT NULL)
);

CREATE TABLE comment (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE,
    message TEXT NOT NULL,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    is_deleted BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE report (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE,
    message TEXT NOT NULL,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    resolved_date DATE CONSTRAINT report_resolved_date_ck CHECK (resolved_date >= creation_date)
);

CREATE TABLE notification (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title TEXT NOT NULL,
    message TEXT NOT NULL,
    sent_date DATE NOT NULL DEFAULT CURRENT_DATE,
    is_read BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE verification_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_org INTEGER NOT NULL REFERENCES organization(id) ON UPDATE CASCADE
);

CREATE TABLE contribution_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_contribution INTEGER NOT NULL REFERENCES contribution(id) ON UPDATE CASCADE
);

CREATE TABLE comment_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_user INTEGER NOT NULL REFERENCES users(id) ON UPDATE CASCADE,
    id_comment INTEGER NOT NULL REFERENCES comment(id) ON UPDATE CASCADE
);

CREATE TABLE goal_reached_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE
);

CREATE TABLE user_goal_reached_notification (
    id_goal_notification INTEGER REFERENCES goal_reached_notification(id) ON UPDATE CASCADE,
    id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE,
    PRIMARY KEY (id_goal_notification, id_user)
);

CREATE TABLE favorite_new_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE
);

CREATE TABLE user_favorite_new_notification (
    id_favorite_notification INTEGER REFERENCES favorite_new_notification(id) ON UPDATE CASCADE,
    id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE,
    PRIMARY KEY (id_favorite_notification, id_user)
);

CREATE TABLE birthday_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_campaign INTEGER NOT NULL REFERENCES campaign(id) ON UPDATE CASCADE
);

CREATE TABLE user_birthday_notification (
    id_birthday_notification INTEGER REFERENCES birthday_notification(id) ON UPDATE CASCADE,
    id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE,
    PRIMARY KEY (id_birthday_notification, id_user)
);

CREATE TABLE report_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_report INTEGER NOT NULL REFERENCES report(id) ON UPDATE CASCADE
);

CREATE TABLE admin_report_notification (
    id_report_notification INTEGER REFERENCES report_notification(id) ON UPDATE CASCADE,
    id_admin INTEGER REFERENCES admin(id) ON UPDATE CASCADE,
    PRIMARY KEY (id_report_notification, id_admin)
);

CREATE TABLE campaign_update_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON UPDATE CASCADE,
    id_campaign_update INTEGER NOT NULL REFERENCES campaign_update(id) ON UPDATE CASCADE
);

CREATE TABLE user_campaign_update_notification (
    id_campaign_update_notification INTEGER REFERENCES campaign_update_notification(id) ON UPDATE CASCADE,
    id_user INTEGER REFERENCES users(id) ON UPDATE CASCADE,
    PRIMARY KEY (id_campaign_update_notification, id_user)
);



-- Indexes

CREATE INDEX IDX_contribution_campaign ON contribution USING btree (id_campaign);
CREATE INDEX IDX_campaign_category ON campaign USING btree (category);
CREATE INDEX IDX_contribution_notification_user ON contribution_notification USING btree (id_user); 



-- FTS indexes

ALTER TABLE campaign
ADD COLUMN tsvectors TSVECTOR;

CREATE OR REPLACE FUNCTION campaign_search_update()
RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.title), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
            );
    END IF;
 
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.title <> OLD.title OR NEW.description <> OLD.description) THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.title), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
           );
        END IF;
    END IF;
RETURN NEW;
END $$
LANGUAGE plpgsql;


CREATE TRIGGER campaign_search_update
BEFORE INSERT OR UPDATE ON campaign
FOR EACH ROW
EXECUTE PROCEDURE campaign_search_update();

CREATE INDEX campaign_search_idx ON campaign USING GIN (tsvectors); 



ALTER TABLE account
ADD COLUMN tsvectors TSVECTOR;

CREATE OR REPLACE FUNCTION account_search_update()
RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
            NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.name), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
            );
    END IF;
 
    IF TG_OP = 'UPDATE' THEN
         IF (NEW.name <> OLD.name OR NEW.description <> OLD.description) THEN
           NEW.tsvectors = (
             setweight(to_tsvector('english', NEW.name), 'A') ||
             setweight(to_tsvector('english', NEW.description), 'B')
           );
         END IF;
    END IF;
RETURN NEW;
END $$
LANGUAGE plpgsql;


CREATE TRIGGER account_search_update
BEFORE INSERT OR UPDATE ON account
FOR EACH ROW
EXECUTE PROCEDURE account_search_update();
 
CREATE INDEX account_search_idx ON account USING GIN (tsvectors); 




-- Triggers

CREATE OR REPLACE FUNCTION prevent_campaign_edit_deadline_goal()
RETURNS TRIGGER AS
$BODY$
BEGIN

    IF NEW.status = 'deleted' OR EXISTS (
        SELECT 1 FROM contribution WHERE id_campaign = OLD.id
    )
    THEN
        IF NEW.goal IS DISTINCT FROM OLD.goal OR
        NEW.deadline_date IS DISTINCT FROM OLD.deadline_date THEN
            RAISE EXCEPTION 'Cannot modify goal or deadline_date for campaign % because it is deleted or has received contributions.', OLD.id;
        END IF;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER prevent_campaign_edit
    BEFORE UPDATE ON campaign
    FOR EACH ROW
    EXECUTE FUNCTION prevent_campaign_edit_deadline_goal();



CREATE OR REPLACE FUNCTION check_contribution_date_before_deadline()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_deadline DATE;

BEGIN

    SELECT deadline_date INTO campaign_deadline
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_deadline IS NULL THEN
        RAISE EXCEPTION 'Campaign with ID % does not exist.', NEW.id_campaign;
    END IF;

    IF NEW.transaction_date > campaign_deadline THEN
        RAISE EXCEPTION 'Contribution date (%) cannot be after campaign deadline (%).', NEW.transaction_date, campaign_deadline;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_contribution_date_before_deadline
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION check_contribution_date_before_deadline();



CREATE OR REPLACE FUNCTION prevent_self_report()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_owner INTEGER;

BEGIN

    SELECT id_user INTO campaign_owner
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_owner = NEW.id_user THEN
        RAISE EXCEPTION 'A campaign creator % cannot report their own campaign (campaign_id=%).', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_report
    BEFORE INSERT ON report
    FOR EACH ROW
    EXECUTE FUNCTION prevent_self_report();



CREATE OR REPLACE FUNCTION prevent_self_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_owner INTEGER;

BEGIN

    SELECT id_user INTO campaign_owner
    FROM campaign
    WHERE id = NEW.id_campaign;

    IF campaign_owner = NEW.id_user THEN
        RAISE EXCEPTION 'A campaign creator % cannot donate to their own campaign (campaign_id=%).', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_contribution
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION prevent_self_contribution();



CREATE OR REPLACE FUNCTION update_campaign_amount_after_contribution()
RETURNS TRIGGER AS
$BODY$
BEGIN

    IF TG_OP = 'INSERT' THEN
        UPDATE campaign
        SET amount_raised = amount_raised + NEW.value
        WHERE id = NEW.id_campaign;

    ELSIF TG_OP = 'DELETE' THEN
        UPDATE campaign
        SET amount_raised = amount_raised - OLD.value
        WHERE id = OLD.id_campaign;

    ELSIF TG_OP = 'UPDATE' AND NEW.value is DISTINCT FROM OLD.value THEN
        UPDATE campaign
        SET amount_raised = amount_raised - OLD.value + NEW.value
        WHERE id = NEW.id_campaign;
    
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER update_campaign_amount
    AFTER INSERT OR UPDATE OR DELETE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION update_campaign_amount_after_contribution();



CREATE OR REPLACE FUNCTION enforce_comment_requires_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    contribution_exists BOOLEAN;

BEGIN

    SELECT EXISTS (
        SELECT 1
        FROM contribution
        WHERE id_user = NEW.id_user
          AND id_campaign = NEW.id_campaign
          AND is_valid = TRUE
    ) INTO contribution_exists;

    IF NOT contribution_exists THEN
        RAISE EXCEPTION 'User % cannot comment on campaign % without contributing first.', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_comment_requires_contribution
    BEFORE INSERT ON comment
    FOR EACH ROW
    EXECUTE FUNCTION enforce_comment_requires_contribution();



CREATE OR REPLACE FUNCTION enforce_single_report_per_user()
RETURNS TRIGGER AS 
$BODY$
DECLARE
    existing_report BOOLEAN;

BEGIN

    SELECT EXISTS (
        SELECT 1
        FROM report
        WHERE id_user = NEW.id_user
          AND id_campaign = NEW.id_campaign
    ) INTO existing_report;

    IF existing_report THEN
        RAISE EXCEPTION 'User % has already reported campaign %.', NEW.id_user, NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_single_report_per_user
    BEFORE INSERT ON report
    FOR EACH ROW
    EXECUTE FUNCTION enforce_single_report_per_user();



CREATE OR REPLACE FUNCTION enforce_campaign_photo_deadline()
RETURNS TRIGGER AS
$BODY$
DECLARE
    campaign_deadline DATE;
    campaign_id INTEGER;

BEGIN

    campaign_id := COALESCE(NEW.id_campaign, OLD.id_campaign);

    SELECT deadline_date
    INTO campaign_deadline
    FROM campaign
    WHERE id = campaign_id;

    IF campaign_deadline IS NULL THEN
        RAISE EXCEPTION 'No campaign found for photo.';
    END IF;

    IF TG_OP = 'INSERT' THEN
        IF CURRENT_DATE > campaign_deadline THEN
            RAISE EXCEPTION 'Cannot add a photo after campaign % deadline (%).', campaign_id, campaign_deadline;
        END IF;

    ELSIF TG_OP = 'DELETE' THEN
        IF CURRENT_DATE > campaign_deadline THEN
            RAISE EXCEPTION 'Cannot remove a photo after campaign % deadline (%).', campaign_id, campaign_deadline;
        END IF;
    
    END IF;

    IF TG_OP = 'DELETE' THEN
        RETURN OLD;
    ELSE 
        RETURN NEW;
    END IF;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER enforce_campaign_photo_deadline
    BEFORE INSERT OR DELETE ON photo
    FOR EACH ROW
    EXECUTE FUNCTION enforce_campaign_photo_deadline();



CREATE OR REPLACE FUNCTION check_campaign_update_after_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE
    contribution_count INTEGER;

BEGIN

    SELECT COUNT(*)
    INTO contribution_count
    FROM contribution
    WHERE id_campaign = NEW.id_campaign
      AND is_valid = TRUE;

    IF contribution_count = 0 THEN
        RAISE EXCEPTION 'Cannot create campaign update for campaign % because it must have at least one contribution.', NEW.id_campaign;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_campaign_update_after_contribution
    BEFORE INSERT ON campaign_update
    FOR EACH ROW
    EXECUTE FUNCTION check_campaign_update_after_contribution();



CREATE OR REPLACE FUNCTION limit_number_photos()
RETURNS TRIGGER AS
$BODY$
DECLARE
    photo_count INTEGER;

BEGIN

    IF NEW.id_campaign IS NOT NULL THEN
        SELECT COUNT(*)
        INTO photo_count
        FROM photo
        WHERE id_campaign = NEW.id_campaign;

        IF photo_count >= 10 THEN
            RAISE EXCEPTION 'Campaign % already has % photos, cannot add more.', NEW.id_campaign, photo_count;
        END IF;
    END IF;

    IF NEW.id_campaign_update IS NOT NULL THEN
        SELECT COUNT(*)
        INTO photo_count
        FROM photo
        WHERE id_campaign_update = NEW.id_campaign_update;

        IF photo_count >= 10 THEN
            RAISE EXCEPTION 'Campaign update % already has % photos, cannot add more.', NEW.id_campaign_update, photo_count;
        END IF;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER limit_number_photos
    BEFORE INSERT ON photo
    FOR EACH ROW
    EXECUTE FUNCTION limit_number_photos();



CREATE OR REPLACE FUNCTION check_campaign_ongoing_before_contribution()
RETURNS TRIGGER AS
$BODY$
DECLARE 
    campaign_status CampaignStatus;

BEGIN

    IF NEW.id_campaign IS NOT NULL THEN
        SELECT status
        INTO campaign_status
        FROM campaign
        WHERE id = NEW.id_campaign;

        IF campaign_status IS NULL THEN
            RAISE EXCEPTION 'Campaign % does not exist.', NEW.id_campaign;
        END IF;

        IF campaign_status <> 'ongoing' THEN
            RAISE EXCEPTION 'Cannot contribute to campaign % because its status is %. Only ongoing campaigns accept contributions.', NEW.id_campaign, campaign_status;
        END IF;
    END IF;

    RETURN NEW;

END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER check_campaign_ongoing_before_contribution
    BEFORE INSERT OR UPDATE ON contribution
    FOR EACH ROW
    EXECUTE FUNCTION check_campaign_ongoing_before_contribution();
```

### A.2. Database population

> Only a sample of the database population script may be included here, e.g. the first 10 lines. The full script must be available in the repository.

``` sql
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Cherry Mohun', 'cmohun0@wsj.com', '$2a$04$HlHoa6f7sfZqnY7PkgcvHeq1TUZlZiuOHne59hBhMeOPtMysBP8Ky', 'In quis justo. Maecenas rhoncus aliquam lacus.', 'http://dummyimage.com/145x100.png/ff4444/ffffff', '11/26/2024', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Ddene Londing', 'dlonding1@ucsd.edu', '$2a$04$e93ST7.Sn9m1wMyuiT4R9O0CspJzu02Q1OEUAcsPcIoOKSaJxTd6K', 'Nulla ac enim. In tempor, turpis nec euismod scelerisque, quam turpis adipiscing lorem, vitae mattis nibh ligula nec sem.', 'http://dummyimage.com/167x100.png/dddddd/000000', '2/24/2025', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Dennet Lohering', 'dlohering2@ocn.ne.jp', '$2a$04$HrZ.Fseu3xU14mniHDzhbOM.BjxjDqTDVV8YwujLuwMqGdz.q.FAO', 'Cras pellentesque volutpat dui. Maecenas tristique, est et tempus semper, est quam pharetra magna, ac consequat metus sapien ut nunc. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Mauris viverra diam vitae quam.', 'http://dummyimage.com/204x100.png/dddddd/000000', '5/22/2025', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Heidi Crosi', 'hcrosi3@ustream.tv', '$2a$04$yTqsK8M68CDkxmTkC8N3EON3BiLfzVsrZ7AVGht/Sak4HWDRuOLSS', 'Donec vitae nisi.', 'http://dummyimage.com/228x100.png/cc0000/ffffff', '11/9/2024', 'deleted');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Lesley Forestel', 'lforestel4@wikimedia.org', '$2a$04$CV2xibxQoL/SVS1imQ9Ce.4.KJM3GQp5vkCjBv9wqKt3DyRGbIA.6', 'Quisque id justo sit amet sapien dignissim vestibulum. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Nulla dapibus dolor vel est. Donec odio justo, sollicitudin ut, suscipit a, feugiat et, eros. Vestibulum ac est lacinia nisi venenatis tristique. Fusce congue, diam id ornare imperdiet, sapien urna pretium nisl, ut volutpat sapien arcu sed augue.', 'http://dummyimage.com/161x100.png/dddddd/000000', '2/17/2025', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Blondy Burfield', 'bburfield5@soundcloud.com', '$2a$04$SwQlmTSrUzqHaz5u7oUfmerOPea96Xc4l2BIou8T2kiuOcQWhP.D2', 'Aenean auctor gravida sem. Praesent id massa id nisl venenatis lacinia.', 'http://dummyimage.com/137x100.png/dddddd/000000', '7/2/2025', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Parrnell Po', 'ppo6@hubpages.com', '$2a$04$AhUHOLTivGnHzGnnpeF5pelPwwauFMc2//3Zpbf62fnMvCP3bmIl6', 'Morbi non lectus. Aliquam sit amet diam in magna bibendum imperdiet. Nullam orci pede, venenatis non, sodales sed, tincidunt eu, felis. Fusce posuere felis sed lacus.', 'http://dummyimage.com/122x100.png/cc0000/ffffff', '12/8/2024', 'active');
insert into account (name, email, password, description, profile_picture_path, creation_date, status) values ('Waldon Hardison', 'whardison7@whitehouse.gov', '$2a$04$y0jM2m2XhMvCXz5rTJAtvO6v0xDMnD3ly0Rt9QVq1A1GqyHuYaP/u', 'Curabitur convallis. Duis consequat dui nec nisi volutpat eleifend. Donec ut dolor.', 'http://dummyimage.com/240x100.png/5fa2dd/ffffff', '10/24/2025', 'banned');

-- removed for brevity
```
---

## Revision history

Changes made to the first submission:

1. Item 1
2. ..

---

GROUP25155, 03/11/2025

* Catarina Oliveira, up202308787@up.pt
* Matilde Fonseca, up202306990@up.pt
* Micael Rotaru, up202303869@up.pt (Editor)