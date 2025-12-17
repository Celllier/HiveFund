# EAP: Architecture Specification and Prototype

> To empower people's dreams and bring positive change to communities.

## A7: Web Resources Specification

> The goal of the Web Resources Specification is to clearly describe the system using OpenAPI. It documents the available endpoints, what they do, the data they accept and return, and how they support the system’s main functionality.

### 1. Overview

| Module | Description | 
| -------- | ------- |
| **M01: Authentication** | Web resources associated with user authentication. Includes the following system features: register as User or Organization, login and logout, and password recovery. |
| **M02: Profile** | Web resources associated with personal profile management. Includes the following system features: profiles list and search, and view and edit personal information. |  
| **M03: Campaign** | Web resources associated with campaigns. Includes the following system features: campaigns list and search, view and edit campaign details, comment, report, and delete campaigns. |  
| **M04: Manage** | Web resources related to viewing and managing a user’s activity history, including donations, past campaigns, and associated organization's information. |  
| **M05: Search** | Web resources for searching campaigns and Organizations, browsing by category, and discovering featured or trending campaigns. | 
| **M06: Favorites and Notifications** | Web resources for managing favorite campaigns and Organizations, and viewing or marking notifications as read. | 
| **M07: Contributions** | Web resources associated with contributions to campaigns and Organizations. |  
| **M08: Static** | Web resources with static content, such as: FAQ, About, Contacts and Main Features pages.|  
| **M09: Administration** | Web resources associated with administration and moderation of the platform. Includes viewing and resolving reports, verifying Organizations, banning users, and accessing the admin dashboard. |   

### 2. Permissions

> Define the permissions used by each module, necessary to access its data and features.  

| Acronym | Permission | Description |
| -------- | ------- |------- |
| **PUB** | Public | Users without priviliges|
| **USR** | User | Generic Authenticated users | 
| **MEM** | Member | Users with access to engagement features (create campaign, donate) |
| **OWN** | Owner | Users who are Owners of an information (own campaign, own comment)| 
| **FUN** | Funder | Users who have funded a campaign |
| **ORG** | Organization | Users who represent an Organization | 
| **ADM** | Admin | HiveFund administrators |


### 3. OpenAPI Specification

> OpenAPI specification in YAML format to describe the vertical prototype's web resources.

[a7_openapi.yaml](https://gitlab.up.pt/lbaw/lbaw2526/lbaw25155/-/blob/main/a7_openapi.yaml)



```yaml
openapi: 3.0.0

info:
  version: '1.0'
  title: 'LBAW HiveFund Web API'
  description: 'Web Resources Specification (A7) for HiveFund'

servers:
- url: http://lbaw.fe.up.pt
  description: Production server

externalDocs:
  description: Find more info here.
  url: https://gitlab.up.pt/lbaw/lbaw2526/lbaw25155/-/wikis/eap

tags:
  - name: 'M01: Authentication'
  - name: 'M02: Profile'
  - name: 'M03: Campaign'
  - name: 'M04: Manage'
  - name: 'M05: Search'
  - name: 'M06: Favorites and Notifications'
  - name: 'M07: Contributions'
  - name: 'M08: Static'
  - name: 'M09: Administration'


paths:
  /login:
    get:
      operationId: R101
      summary: 'R101: Login Form'
      description: 'Provide login form. Access: PUB. UI22'
      tags:
          - 'M01: Authentication'
      responses:
          '200':
            description: 'Ok. Show Log-in UI'

    post:
      operationId: R102
      summary: 'R102: Login Action'
      description: 'Process the login form submission. Access: PUB'
      tags:
        - 'M01: Authentication'
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                email:
                  type: string
                password:
                  type: string
              required:
                - email
                - password
      responses:
        '302':
          description: 'Redirect after processing user credentials'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful authentication. Redirect to profile page'
                  value: '/users/{user_id}'
                302Error:
                  description: 'Wrong credentials. Redirect to login form'
                  value: '/login/'

  /logout:
    post:
      operationId : R103
      summary: 'R103: Logout Action'
      description: 'Logout the authenticated user. Access: USR'
      tags:
        - 'M01: Authentication'
      responses:
          '302':
            description: 'Redirect after processing logout'
            headers:
              Location:
                schema:
                  type: string
                examples:
                  302Success:
                    description: 'Successful logout. Redirect to main page'
                    value: '/'
                  302Error:
                    description: 'Error in Logout. Redirect to main page'
                    value: '/'

  /register/user:
    get:
      operationId: R104
      summary: 'R104: User Register Form'
      description: 'Provide user register form. Access: PUB. UI21'
      tags:
        - 'M01: Authentication'
      responses:
        '200':
          description: 'Ok. Show User Register UI'
    
    post:
      operationId: R105
      summary: 'R105: User Register Action'
      description: 'Process user register form submission. Access: PUB'
      tags:
        - 'M01: Authentication'
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                name:
                  type: string
                email:
                  type: string
                password:
                  type: string
                picture:
                  type: string
                  format: binary
                date_of_birth:
                  type: string
                  format: date
              required:
                - name
                - email
                - password
                - date_of_birth
      responses:
        '302':
          description: 'Redirect after processing the new user information'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful profile creation. Redirect to profile page'
                  value: '/users/{user_id}'
                302Error:
                  description: 'Failure in profile creation. Redirect to user register form'
                  value: '/login/user'

  /register/organization:
    get:
      operationId: R106
      summary: 'R106: Organization Register Form'
      description: 'Provide organization register form. Access: PUB. UI21'
      tags:
        - 'M01: Authentication'
      responses:
        '200':
          description: 'Ok. Show Organization Register UI'
    
    post:
      operationId: R107
      summary: 'R107: User Register Action'
      description: 'Process organization register form submission. Access: PUB'
      tags:
        - 'M01: Authentication'
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                name:
                  type: string
                email:
                  type: string
                password:
                  type: string
                picture:
                  type: string
                  format: binary
                contact_email:
                  type: string
                registration_number:
                  type: string
                address:
                  type: string
                established_year:
                  type: integer
    
              required:
                - name
                - email
                - password
                - contact_email
                - registration_number
                - established_year
      responses:
        '302':
          description: 'Redirect after processing the new organization information'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful profile creation. Redirect to profile page'
                  value: '/users/{user_id}'
                302Error:
                  description: 'Failure in profile creation. Redirect to user register form'
                  value: '/login/organization'

  /login/recover-password:
    get:
      operationId: R108
      summary: 'R108: Password Recovery Form'
      description: 'Provide password recovery form where user can request a password reset link. Access: PUB. UI23'
      tags:
        - 'M01: Authentication'
      responses:
        '200':
          description: 'Ok. Show password recovery form'

    post:
      operationId: R109
      summary: 'R109: Password Recovery Action'
      description: 'Process the password recovery form submission. Sends recovery email if address is valid. Access: PUB'
      tags:
        - 'M01: Authentication'
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                email:
                  type: string
                  format: email
              required:
                - email
      responses:
        '302':
          description: 'Redirect after processing password recovery request'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Email sent. Redirect to confirmation page'
                  value: '/login/recover-password/sent'
                302Error:
                  description: 'Invalid email. Redirect back to recovery form with error message'
                  value: '/login/recover-password'

  /login/recover-password/{token}:
    get:
      operationId: R110
      summary: 'R110: Reset Password Form'
      description: 'Display form to set a new password, using the token sent to the user. Access: PUB'
      tags:
        - 'M01: Authentication'
      parameters:
        - name: token
          in: path
          required: true
          description: 'Unique token received by email for password reset'
          schema:
            type: string
      responses:
        '200':
          description: 'Ok. Show new password form'

    post:
      operationId: R111
      summary: 'R111: Reset Password Action'
      description: 'Process new password submission. Access: PUB'
      tags:
        - 'M01: Authentication'
      parameters:
        - name: token
          in: path
          required: true
          description: 'Unique token received by email for password reset'
          schema:
            type: string
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                password:
                  type: string
                  format: password
                confirm_password:
                  type: string
                  format: password
              required:
                - password
                - confirm_password
      responses:
        '302':
          description: 'Redirect after processing password reset'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Password successfully changed. Redirect to login page'
                  value: '/login'
                302Error:
                  description: 'Invalid or expired token. Redirect to password recovery form'
                  value: '/login/recover-password'

  /users/{id_user}:
    get:
      operationId: R201
      summary: 'R201: View User Profile'
      description: 'Show user profile. Access: PUB. U31'
      tags:
        - 'M02: Profile'  
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true  
      responses:
        '200':
          description: 'Ok. Show User Profile UI'
    
    put:
      operationId: R202
      summary: 'R202: Update User Profile'
      description: 'Process update of user profile. Access: OWN, ADM'
      tags:
        - 'M02: Profile'
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true  

      requestBody:
        required: true
        content:
          multipart/form-data:
            schema:
              type: object
              properties:
                name:
                  type: string
                email:
                  type: string
                password:
                  type: string
                description:
                  type: string
                photo:
                  type: string
                  format: binary
      responses:
        '302':
          description: 'Redirect after processing the user profile update'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful profile update. Redirect to user profile page'
                  value: '/users/{id_user}'
                302Error:
                  description: 'Failure in profile update. Redirect back to edit profile form'
                  value: '/users/{id_user}/edit'


    delete:
      operationId: R203
      summary: 'R203: Delete User Profile'
      description: 'Process user deletion. Access: OWN, ADM'
      tags:
        - 'M02: Profile'  
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true  
      responses:
        '200':
          description: 'Ok. User Profile deleted successfully'

  /users/{id_user}/edit:
    get:
      operationId: R204
      summary: 'R204: Edit User Profile Form'
      description: 'Provide user profile edit form. Access: OWN, ADM. U34'
      tags:
          - 'M02: Profile'
      parameters:
        - name: id_user
          in: path
          required: true
          description: 'ID of the user to edit'
          schema:
            type: integer
      responses:
          '200':
            description: 'Ok. Show user profile edit UI'

  /users/{id_user}/ban:
    put:
      operationId: R205
      summary: 'R205: Ban/Unban User'
      description: 'Ban/Unban a user by updating their status. Access: ADM'
      tags:
        - 'M02: Profile'
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true
      requestBody:
            required: true
            content:
              application/x-www-form-urlencoded::
                schema:
                  type: object
                  properties:
                    status:
                      type: string
                      enum: [active, banned]
                  required:
                    - status 
      responses:
        '302':
          description: 'Redirect after processing the ban of user'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successfully changed user status. Redirect to admin dashboard'
                  value: '/admin'
                302Error:
                  description: 'Failure in changing user status. Redirect back to user profile'
                  value: '/users/{id_user}'

  /organizations/{id_organization}:
    parameters:
      - name: id_organization
        in: path
        required: true
        description: 'ID of the organization'
        schema:
          type: integer

    get:
      operationId: R206
      summary: 'R206: View Organization Profile'
      description: 'Show organization profile. Access: PUB. UI31'
      tags:
        - 'M02: Profile'
      responses: 
        '200':
          description: 'Ok. Show Organization Profile UI'

    put:
      operationId: R207
      summary: 'R207: Update Organization Profile'
      description: >
        Process update of organization profile. Access: ORG, ADM
        Fields `isVerified` and `verifiedYear` are admin-only and ignored if updated by regular users.
      tags:
        - 'M02: Profile'
      requestBody:
        required: true
        content:
          multipart/form-data:
            schema:
              type: object
              properties:
                name:
                  type: string
                email:
                  type: string
                  format: email
                password:
                  type: string
                  format: password
                description:
                  type: string
                photo: 
                  type: string
                  format: binary
                contact_email:
                  type: string
                  format: email
                address:
                  type: string
                is_verified:
                  type: boolean
                verified_year:
                  type: integer
                  minimum: 1800
      responses:
        '302':
          description: 'Redirect after processing the organization profile update'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful profile update. Redirect to user organization page'
                  value: '/organizations/{id_organization}'
                302Error:
                  description: 'Failure in profile update. Redirect back to edit profile form'
                  value: '/organizations/{id_organization}/edit'

    delete:
      operationId: R208
      summary: 'R208: Delete Organization Profile'
      description: 'Process organization deletion. Access: ORG, ADM'
      tags:
        - 'M02: Profile'
      responses:
        '200':
          description: 'Ok. Organization profile deleted successfully'


  /organizations/{id_organization}/edit:
    get:
      operationId: R209
      summary: 'R209: Edit Organization Profile Form'
      description: 'Provide organization profile edit form. Access: ORG, ADM. UI34'
      tags:
        - 'M02: Profile'
      parameters:
        - name: id_organization
          in: path
          required: true
          description: 'ID of the organization to edit'
          schema:
            type: integer
      responses:
        '200':
          description: 'Ok. Show organization profile edit UI'

  /organizations/{id_organization}/contributions/create:
    get:
      operationId: R701
      summary: 'R701: Create Contribution to Organization Form'
      description: 'Provide a form to make a donation to the organization. Access: MEM'
      tags:
        - 'M07: Contributions'
      parameters:
      - name: id_organization
        in: path
        required: true
        description: 'ID of the organization to donate to'
        schema:
          type: integer
      responses: 
        '200':
          description: 'Ok. Show contribution to organization form UI'
                  
  /organizations/{id_organization}/contributions:
    post:
      operationId: R702
      summary: 'R702: Create Contribution to Organization Action'
      description: 'Submit a donation to the organization. Access: MEM'
      tags:
        - 'M07: Contributions'
      parameters:
        - name: id_organization
          in: path
          required: true
          description: 'ID of the organization to donate to'
          schema:
            type: integer
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                value:
                  type: number
                  format: float
                payment_method:
                  type: string
                  example: 'Credit Card'
              required:
                - value
                - payment_method
      responses:
        '302':
          description: 'Redirect after processing the new contribution information'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful contribution. Redirect to organization page'
                  value: '/organizations/{id_organization}'
                302Error:
                  description: 'Failure in making contribution. Redirect to contribution to organization form'
                  value: '/organizations/{id_organization}/contributions/create'
        
  /organizations/{id_organization}/favorite:
    parameters:
      - name: id_organization
        in: path
        required: true
        description: 'ID of the organization to add/remove from favorites'
        schema:
          type: integer

    post:
      operationId: R601
      summary: 'R601: Add Organization to Favorites Action'
      description: 'Add the organization to the authenticated user’s favorites. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200': 
          description: 'Organization successfully added to favorites'
        '400':
          description: 'Bad request. Organization already in favorites or invalid ID'
        '401':
          description: 'Unauthorized. User must be authenticated'

    delete:
      operationId: R602
      summary: 'R602: Remove organization from Favorites'
      description: 'Remove the organization from the authenticated user’s favorites. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200': 
          description: 'Organization successfully removed from favorites'
        '400':
          description: 'Bad Request. Organization not in favorites or invalid ID'
        '401':
          description: 'Unauthorized. User must be authenticated'


  /campaigns/create:
    get:
      operationId: R301
      summary: 'R301: Campaign Creation Form'
      description: 'Provide the form to create a new campaign. Access: MEM. UI52'
      tags:
        - 'M03: Campaign'
      responses:
        '200':
          description: 'Ok. Show campaign creation form UI'

  /campaigns:
    post:
      operationId: R302
      summary: 'R302: Campaign Creation Action'
      description: 'Process campaign creation form submission. Access: MEM'
      tags:
          - 'M03: Campaign'
    
      requestBody:
        required: true
        content:
          multipart/form-data:
            schema:
              type: object
              properties:
                title:
                  type: string
                description:
                  type: string
                  nullable: true
                goal:
                  type: number
                deadline_date:
                  type: string
                  format: date
                category:
                  type: integer
                creator_id:
                  type: integer
                organization_id:
                  type: integer
                  nullable: true
                images:
                  type: array
                  items:
                    type: string
                    format: binary
                  nullable: true
              required:
                - title
                - goal
                - deadline_date
                - category
                - creator

      responses:
          '302':
            description: 'Redirect after processing the new campaign information'
            headers:
              Location:
                schema:
                  type: string
                examples:
                  302Success:
                    description: 'Successful campaign creation. Redirect to campaign page'
                    value: '/campaigns/{id_campaign}'
                  302Error:
                    description: 'Failure in campaign creation. Redirect to campaign creation form'
                    value: '/campaigns/create'

  /campaigns/{id_campaign}:
    parameters:
      - name: id_campaign
        in: path
        required: true
        description: 'ID of the campaign'
        schema:
          type: integer
        
    get:
      operationId: R303
      summary: 'R303: View Campaign in Detail'
      description: 'Show campaign details. Access: PUB. UI41'
      tags:
        - 'M03: Campaign'
      responses:
        '200':
          description: 'Ok. Show Campaign Details UI'

    put:
      operationId: R304
      summary: 'R304: Update Campaign'
      description: 'Process update of campaign details. Access: OWN, ADM'
      tags:
        - 'M03: Campaign'
      requestBody:
        required: true
        content:
          multipart/form-data:
            schema:
              type: object
              properties:
                title:
                  type: string
                description:
                  type: string
                  nullable: true
                goal:
                  type: number
                deadline_date:
                  type: string
                  format: date
                category:
                  type: integer
                images:
                  type: array
                  items:
                    type: string
                    format: binary
                  nullable: true
      responses:
        '302':
          description: 'Redirect after processing the campaign update'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful campaign edit. Redirect to campaign page'
                  value: '/campaigns/{id_campaign}'
                302Error:
                  description: 'Failure in campaign edit. Redirect back to edit campaign form'
                  value: '/campaigns/{id_campaign}/edit'

    delete:
      operationId: R305
      summary: 'R305: Delete Campaign'
      description: 'Delete a campaign. Access: OWN, ADM'
      tags:
        - 'M03: Campaign'
      responses:
        '200':
          description: 'Ok. Campaign deleted successfully'


  /campaigns/{id_campaign}/edit:
    get:
      operationId: R306
      summary: 'R306: Edit Campaign Form'
      description: 'Provide the campaign edit form. Access: OWN, ADM. UI53'
      tags:
        - 'M03: Campaign'
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign to edit'
          schema:
            type: integer
      responses:
        '200':
          description: 'Ok. Show campaign edit form UI'

  /campaigns/{id_campaign}/favorite:
    parameters:
      - name: id_campaign
        in: path
        required: true
        description: 'ID of the campaign to add/remove from favorites'
        schema:
          type: integer

    post:
      operationId: R603
      summary: 'R603: Add Campaign to Favorites Action'
      description: 'Add the campaign to the authenticated user favorites. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200':
          description: 'Campaign successfully added to favorites'
        '400':
          description: 'Bad Request. Campaign already found in favorites or invalid ID'
        '401':
          description: 'Unauthorized. User must be authenticated'

    delete:
      operationId: R604
      summary: 'R604: Remove Campaign from Favorites'
      description: 'Remove the campaign from the authenticated user favorites. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200':
          description: 'Campaign successfully removed from favorites'
        '400':
          description: 'Bad Request. Campaign not in favorites or invalid ID'
        '401':
          description: 'Unauthorized. User must be authenticated'

  /campaigns/{id_campaign}/contributions/create:
    get:
      operationId: R703
      summary: 'R703: Create Contribution to Campaign Form'
      description: 'Provide a form to make a donation to the campaign. Access: MEM'
      tags:
        - 'M07: Contributions'
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign to donate to'
          schema:
            type: integer
      responses:
        '200':
          description: 'Ok. Show contribution to campaign form UI'

  /campaigns/{id_campaign}/contributions:
    post:
      operationId: R704
      summary: 'R704: Create Contribution to Campaign Action'
      description: 'Submit a donation to the campaign. Access: MEM'
      tags:
        - 'M07: Contributions'
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign to donate to'
          schema:
            type: integer
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                amount:
                  type: number
                  format: float
                payment_method:
                  type: string
                  example: 'Credit Card'
              required:
                - amount
                - payment_method
      responses:
        '302':
          description: 'Redirect after processing the new contribution information'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'Successful contribution. Redirect to campaign page'
                  value: '/campaigns/{id_campaign}'
                302Error:
                  description: 'Failure in making contribution. Redirect to contribution to campaign form'
                  value: '/campaigns/{id_campaign}/contributions/create'

  /campaigns/{id_campaign}/updates/create:
    get:
      operationId: R307
      summary: 'R307: Create Campaign Update Form'
      description: 'Provide the form to create a new campaign update. Access: OWN, ADM'
      tags:
        - 'M03: Campaign'
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign we want to add update to'
          schema:
            type: integer
      responses:
        '200':
          description: 'Ok. Show campaign update form UI'

  /campaigns/{id_campaign}/updates:
    post:
      operationId: R308
      summary: 'R308: Campaign Update Creation Action'
      description: 'Process campaign update creation form submission. Access: OWN, ADM'
      tags:
          - 'M03: Campaign'  
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign in which we want to add the update'
          schema:
            type: integer
      requestBody:
        required: true
        content:
          multipart/form-data:
            schema:
              type: object
              properties:
                title:
                  type: string
                message:
                  type: string
                images:
                  type: array
                  items:
                    type: string
                    format: binary
                  nullable: true
              required:
                - title
                - message
      responses:
          '302':
            description: 'Redirect after processing the new campaign update information'
            headers:
              Location:
                schema:
                  type: string
                examples:
                  302Success:
                    description: 'Successful campaign update creation. Redirect to campaign page'
                    value: '/campaigns/{id_campaign}'
                  302Error:
                    description: 'Failure in campaign update creation. Redirect to campaign update creation form'
                    value: '/campaigns/{id_campaign}/updates/create'



  /campaigns/{id_campaign}/reports:
    post:
      operationId: R310
      summary: 'R310: Report Creation Action'
      description: 'Submit a new report about a specific campaign. Access: MEM'
      tags:
        - 'M03: Campaign'
      parameters:
        - name: id_campaign
          in: path
          required: true
          description: 'ID of the campaign to report'
          schema:
            type: integer
      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                message:
                  type: string
                  nullable: false
              required:
                - content
      responses:
        '302':
          description: 'Redirect after processing the report submission'
          headers:
            Location:
              schema:
                type: string
              examples:
                302Success:
                  description: 'The campaign was successfully reported. Redirect to campaign list page'
                  value: '/campaigns'
                302Error:
                  description: 'Failed to add report. Redirect back to campaign page.'
                  value: '/campaigns/{id_campaign}' 



  /my-campaigns:
    get:
      operationId: R401
      summary: 'R401: View My Campaigns'
      description: 'Show all campaigns created by the user. Access: OWN. UI51'
      tags:
        - 'M04: Manage'
      responses:
        '200' : 
          description: 'Ok. Show all campaigns created by the user'
          
          
          
  /api/users/{id_user}/campaigns:              #campaigns from user
    get:
      operationId: R402 
      summary: 'R402: Get User Campaigns API' 
      description: 'Returns user campaigns as JSON. Acess: PUB'
      tags:
        - 'M04: Manage'
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true

        - in: query
          name: status
          description: Filter by campaign status
          schema:
            type: string
            enum: [ongoing, completed]
          required: false
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
      
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    title:
                      type: string
                    description:
                      type: string
                      nullable: true
                    goal:
                      type: number
                      format: float
                    amount_raised:
                      type: number
                      format: float
                    created_date:
                      type: string
                      format: date
                    deadline_date:
                      type: string
                      format: date
                    creator:
                      type: string
                    photo:
                      type: string
                      format: uri
                      nullable: true

                example:
                  - id: 1
                    title: Fundraiser for Starving People
                    description: I have created this fundraiser to help bring hot food to starving people in my local city.
                    goal: 500.0
                    amount_raised: 220.50
                    created_date: 2/10/2025
                    deadline_date: 1/1/2026
                    creator: Sara Smith
                    photo: null

          
          
  /api/users/{id_user}/contributions:      
    get:
      operationId: R403 
      summary: 'R403: Get User Contributions API'
      description: 'Returns user contributions as JSON. Acess: PUB'
      tags:
        - 'M04: Manage'
      parameters:
        - in: path
          name: id_user
          schema:
            type: integer
          required: true
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false

      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    id_campaign:
                      type: integer
                    id_organization:
                      type: string
                      nullable: true
                    campaign_title:
                      type: string
                    value:
                      type: number
                      format: float
                    transaction_date:
                      type: string
                      format: date
                example:
                  - id: 1
                    id_campaign: 1
                    id_organization: null
                    campaign_title: 'Bring Hot Food to Homeless'
                    value: 20.0
                    transaction_date: 3/2/2025
                    
  
  /my-organization:
    get:
      operationId: R404
      summary: 'R404: View My Organization'
      description: 'Show the organization profile and associated campagins. Access: OWN. UI54'
      tags: 
        - 'M04: Manage'
      responses: 
        '200':
          description: 'Ok. Show organization profile and associated campaigns'
  
  
  /favorites:
    get:
      operationId: R605
      summary: 'R605: View Favorite Campaigns and Organization'
      description: 'Show all campaigns and organizations marked as favorite by the user. Access: USR. UI33'
      tags: 
        - 'M06: Favorites and Notifications'
      responses:
        '200':
          description: 'Ok. Show all favorite campaigns and organizations'
  
  /notifications:
    get:
      operationId: R606
      summary: 'R606: View Notifications'
      description: 'Show all notifications related to the user. Access: USR. UI32'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200':
          description: 'Ok. Show all notifications for the user'
    
  /notifications/{id_notification}:
    put:
      operationId: R607
      summary: 'R607: Mark Notification as Read'
      description: 'Mark a specific notification as read. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      parameters:
        - name: id_notification
          in: path
          required: true
          description: 'Notification ID'
          schema:
            type: integer

      responses:
        '200':
          description: 'Ok. Notification marked as read'
        '403':
          description: 'Notification not from User'
        '404':
          description: 'Notification not found'
  
  /notifications/mark-all-read:
    put:
      operationId: R608
      summary: 'R608: Mark All Notifications as Read'
      description: 'Mark all notifications as read. Access: USR'
      tags:
        - 'M06: Favorites and Notifications'
      responses:
        '200':
          description: 'Ok. All notifications marked as read'
        '401':
          description: 'User not Authenticated'
        '403':
          description: 'Notification not from User'
  

  
  /discovery/{category}:
    get:
      operationId: R501
      summary: 'R501: Discovery by Category Page'
      description: 'Show campaigns filtered by category. Access: PUB. UI43'
      tags:
        - 'M05: Search'
      parameters:
        - in: path
          name: category
          required: true
          schema:
            type: string
          description: 'Campaign category to filter by'
      responses:
        '200':
          description: 'Ok. Show campaigns in the specified category'
        '404':
          description: 'Category not found'
  
  
  /admin:
      get:
        operationId: R901
        summary: 'R901: Admin Dashboard'
        description: 'Show admin dashboard with reports and user management. Access: ADM. UI61  '
        tags:
          - 'M09: Administration'
        responses:
          '200':
            description: 'Ok. Show admin dashboard UI'
  
  /admin/organizations/{id_organization}:
      put:
        operationId: R902
        summary: 'R902: Verify Organization'
        description: 'Verify an organization and mark it as verified. Access: ADM'
        tags:
          - 'M09: Administration'
        parameters:
          - name: id_organization
            in: path
            required: true
            description: 'ID of the organization to verify'
            schema:
              type: integer
        requestBody:
          required: true
          content:
            application/json:
              schema:
                type: object
                properties:
                  is_verified:
                    type: boolean
                  verified_year:
                    type: integer
                    minimum: 1800
                required:
                  - is_verified
                  - verified_year
        responses:
          '200':
            description: 'Ok. Organization verification status updated successfully'
          '400':
            description: 'Bad Request. Invalid input data'

  /admin/reports/{id_report}:
    put:
      operationId: R903
      summary: 'R903: Resolve Report'
      description: 'Change the status of a report. Access: ADM'
      tags:
        - 'M09: Administration'
      parameters:
        - name: id_report
          in: path
          required: true
          description: 'Report ID to resolve'
          schema:
            type: integer

      requestBody:
        required: true
        content:
          application/json:
            schema:
              type: object
              properties:
                isResolved:
                  type: boolean
              required:
                - isResolved
      responses:
        '200':
          description: 'Ok. Report status updated successfully'
        '400':
          description: 'Bad Request. Invalid input data'
          



  /about:
    get: 
      operationId: R801
      summary: 'R801: About Page'
      description: 'Show the static About Us page. Access: PUB. UI12'
      tags:
        - 'M08: Static'
      responses:
        '200':
          description: 'Ok. Show About Us page'

  /contact:
    get:
      operationId: R802
      summary: 'R802: Contact Page'
      description: 'Show the static Contact page. Access: PUB. UI11'
      tags:
        - 'M08: Static'
      responses:
        '200':
          description: 'Ok. Show Contact page'

  /faq:
    get:
      operationId: R803
      summary: 'R803: FAQ Page'
      description: 'Show the static Frequently Asked Questions page. Access: PUB. UI13'
      tags:
        - 'M08: Static'
      responses:
        '200':
          description: 'Ok. Show FAQ page'

  /main-features:
    get:
      operationId: R804
      summary: 'R804: Main Features Page'
      description: 'Show the static Main Features page. Access: PUB. UI14'
      tags:
        - 'M08: Static'
      responses:
        '200':
          description: 'Ok. Show Main Features page'


  /api/campaigns: 
    get:
      operationId: R502 
      summary: 'R502: Search Campaigns API'   
      description: 'Searches for campaigns and returns the results as JSON. Access: PUB'
      tags:
        - 'M05: Search'
      parameters:
        - in: query
          name: query
          description: String to use for full-text search
          schema:
            type: string
          required: false

        - in: query
          name: category
          description: Category of the Campaign
          schema:
            type: string
          required: false

        - in: query
          name: min_goal
          description: Minimum goal of Campaign
          schema:
            type: integer
          required: false

        - in: query
          name: max_goal
          description: Maximum goal of Campaign
          schema:
            type: integer
          required: false

        - in: query
          name: created_after
          description: Campaigns created after this date
          schema:
            type: string
            format: date
          required: false
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
            
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: string
                    title:
                      type: string
                    description:
                      type: string
                      nullable: true
                    goal:
                      type: number
                      format: float
                    amount_raised:
                      type: number
                      format: float
                    created_date:
                      type: string
                      format: date
                    deadline_date:
                      type: string
                      format: date
                    creator:
                      type: string
                    photo:
                      type: string
                      format: uri
                      nullable: true

                example:
                  - id: 1
                    title: Fundraiser for Starving People
                    description: I have created this fundraiser to help bring hot food to starving people in my local city.
                    goal: 500.0
                    amount_raised: 220.50
                    created_date: 2/10/2025
                    deadline_date: 1/1/2026
                    creator: Sara Smith
                    photo: null



  /api/organizations:  
    get:
      operationId: R503 
      summary: 'R503: Search Organizations API'
      description: 'Searches for oragnizations and returns the results as JSON. Access: PUB'
      tags:
        - 'M05: Search'
      parameters:
        - in: query
          name: query
          description: String to use for full-text search
          schema:
            type: string
          required: false
        
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
      
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    name:
                      type: string
                    description:
                      type: string
                    contact_email:
                      type: string
                    registration_number:
                      type: string
                    address:
                      type: string
                      nullable: true
                    photo:
                      type: string
                      format: uri
                      nullable: true

                example:
                  - id: 1
                    name: UNICEF
                    description: UNICEF is an agency of the United Nations responsible for providing humanitarian and developmental aid to children worldwide.
                    contact_email: webmaster@unicef.org
                    registration_number: 13-1760110
                    address: 3, United Nations Plaza, New York, NY 10017, USA
                    photo: null




  /admin/users: 
    get:
      operationId: R904 
      summary: 'R904: Search Users'    
      description: 'Searches for users and returns the results as JSON. Access: ADM'

      tags:
        - 'M09: Administration'
      parameters:
        - in: query
          name: query
          description: String to use for full-text search
          schema:
            type: string
          required: false
        
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
      
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    name:
                      type: string
                    description:
                      type: string
                      nullable: true
                    creation_date:
                      type: string
                    photo:
                      type: string
                      format: uri
                      nullable: true
                  
                example:
                  - id: 1
                    name: Archy Marshall
                    description: I am a musician trying to raise money with my art to donate to the less fortunate.
                    creation_date: 1/10/2025
                    photo: null



  /admin/reports:
    get:
      operationId: R905 
      summary: 'R905: Get Reports'    
      description: 'Returns reports as JSON. Access: ADM'

      tags:
        - 'M09: Administration'
      
      parameters:
        - in: query
          name: resolved
          description: Status of report
          schema:
            type: boolean
          required: false
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
      
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    reporter:
                      type: string
                    message:
                      type: string
                    creation_date:
                      type: string
                      format: date  
                    resolved_date:
                      type: string
                      format: date 
                      nullable: true
                    reported_title:
                      type: string                    

                example:
                  - id: 1
                    reporter: Rafael Lange
                    message: This campaign is a scam!
                    creation_date: 12/9/2025
                    resolved_date: null
                    reported_title: I am Scamming you!





  /api/organizations/{id_organization}/campaigns: #campaigns assocaited with org
    get:
      operationId: R405 
      summary: 'R405: Get Organization Associated Campaigns API'    
      description: 'Returns organization associated campaigns as JSON. Acess: PUB'
      tags:
        - 'M04: Manage'
      parameters:
        - in: path
          name: id_organization
          schema:
            type: integer
          required: true

        - in: query
          name: status
          description: Filter by campaign status
          schema:
            type: string
            enum: [ongoing, completed]
          required: false
        
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
      
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    title:
                      type: string
                    description:
                      type: string
                      nullable: true
                    goal:
                      type: number
                      format: float
                    amount_raised:
                      type: number
                      format: float
                    created_date:
                      type: string
                      format: date
                    deadline_date:
                      type: string
                      format: date
                    creator:
                      type: string
                    photo:
                      type: string
                      format: uri
                      nullable: true

                example:
                  - id: 1
                    title: Fundraiser for Starving People
                    description: I have created this fundraiser to help bring hot food to starving people in my local city.
                    goal: 500.0
                    amount_raised: 220.50
                    created_date: 2/10/2025
                    deadline_date: 1/1/2026
                    creator: Sara Smith
                    photo: null
    




                    
                    
  /api/organization/{id_organization}/contributions:      
    get:
      operationId: R406 
      summary: 'R406: Get Contributions to Organization API'    
      description: 'Returns contributions to organization as JSON. Acess: PUB'
      tags:
        - 'M04: Manage'
      parameters:
        - in: path
          name: id_organization
          schema:
            type: integer
          required: true
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false

      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    id_campaign:
                      type: integer
                      nullable: true
                    id_organization:
                      type: integer
                    campaign_title:
                      type: string
                      nullable: true
                    value:
                      type: number
                      format: float
                    transaction_date:
                      type: string
                      format: date
                example:
                  - id: 1
                    id_campaign: null
                    id_organization: 1
                    campaign_title: null
                    value: 20.0
                    transaction_date: 3/2/2025
    
  /api/campaigns/{id_campaign}/comments:
    get:
      operationId: R311
      summary: 'R311: Get Campaign Comments API'
      description: 'Returns comments from the campaign as JSON. Access: PUB'
      tags:
        - 'M03: Campaign'
      parameters:
        - in: path
          name: id_campaign
          schema:
            type: integer
          required: true
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
          
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    message:
                      type: string
                    created_date:
                      type: string
                      format: date
                    creator_id:
                      type: integer
                    creator_name:
                      type: string
                    creator_photo:
                      type: string
                      format: uri

                example:
                  - id: 1
                    message: 'I love your Campaign!!'
                    created_date: 1/1/2025
                    creator_id: 1
                    creator_name: Archy Marshall
                    creator_photo: null
                      
    post:
      operationId: R309
      summary: 'R309: Comment Creation Action'
      description: 'Submit a new comment on a specific campaign. Access: FUN'
      tags:
        - 'M03: Campaign'
      parameters:
        - name: id_campaign
          in: path
          required: true
          schema:
            type: integer
      requestBody:
        required: true
        content:
          application/json:
            schema:
              type: object
              properties:
                message:
                  type: string
              required:
                - message
      responses:
        '200':
          description: 'Comment created successfully'
          content:
            application/json:
              schema:
                type: object
                properties:
                  message:
                    type: string
        '400':
          description: 'Bad Request. Invalid input'
        '401':
          description: 'No Funder Permissions'
          
  
  /api/campaigns/{id_campaign}/contributions:  #--contributions to campaign
    get:
      operationId: R312 
      summary: 'R312: Get Campaign Contributions API'    
      description: 'Returns campaigns contributions as JSON. Acess: PUB'
      tags:
        - 'M03: Campaign'
      parameters:
        - in: path
          name: id_campaign
          schema:
            type: integer
          required: true
          
        - in: query
          name: limit
          description: Number of results to return.
          schema:
            type: integer
            minimum: 1
            default: 10
          required: false
          
        - in: query
          name: offset
          description: Number of results to skip before starting to collect results.
          schema:
            type: integer
            minimum: 0
            default: 0
          required: false
          
      responses:
        '200':
          description: Success
          content:
            application/json:
              schema:
                type: array
                items:
                  type: object
                  properties:
                    id:
                      type: integer
                    id_funder:
                      type: integer
                    funder_name:
                      type: string
                    value:
                      type: number  
                      format: float
                example:
                  - id: 1
                    id_funder: 1
                    funder_name: Archy Marshall
                    value: 50.0 
                    



```

---


## A8: Vertical prototype

> The goal of this Vertical Prototype is to demonstrate the core functionality of the system. It covers essential user actions, such as creating and updating profiles and logging in, as well as full CRUD operations for campaigns, and donating to them. Additionally, it includes search features, like searching for campaigns, and in the case of administrators, even search for users.

### 1. Implemented Features

#### 1.1. Implemented User Stories

| User Story Reference | Name | Priority | Responsible | Description |
|----------------------|------|----------|-------------|-------------|
| US01 | View Campaigns | High | Micael Rotaru | As a User I want to view created campaigns, so that I can stay informed about the running campaigns. |
| US02 | View Campaign Details | High | Matilde Fonseca | As a User I want to view the details of a campaign, so that I can learn more about the initiative. |
| US03 | Search Campaigns | High | Micael Rotaru | As a User I want to search for specific campaigns, so that I can quickly find campaigns I'm interested in. |
| US04 | View Profiles | High | Catarina Oliveira | As a User I want to view people’s profiles, so that I can learn more about them. |
| US05 | Exact Match Search | High | Micael Rotaru | As a User I want to search using exact keywords, so that I can find results with their precise names. |
| US06 | Full-text Search | High | Micael Rotaru | As a User I want to search using incomplete keywords, so that I can find results even when I don't remember the exact wording. |
| US21 | Register as User | High | Micael Rotaru | As a Visitor I want to register as a User, so that I can create an account and gain access to privileged features. |
| US22 | Login | High | Micael Rotaru | As a Visitor I want to login into the system, so that I have privileged access to the system's information. |
| US31 | Logout | High | Catarina Oliveira | As an Authenticated User I want to logout, so that I protect myself from unauthorized access. |
| US32 | View Own Profile | High | Catarina Oliveira | As an Authenticated User I want to view my own profile, so that I can review my personal information and activity. |
| US33 | Update Display Name | Medium | Catarina Oliveira | As an Authenticated User I want to edit my display name, so that my profile reflects my current identity. |
| US34 | Update Profile Description | Medium | Catarina Oliveira | As an Authenticated User I want to edit my profile description, so that I can share relevant information about myself and explain what I stand for. |
| US41 | Create Campaign | High | Matilde Fonseca | As a Member I want to create a crowdfunding campaign, so that people can support my cause. |
| US42 | Donate to Campaign | High | Micael Rotaru | As a Member I want to contribute to a campaign, so that I support the initiative to reach their goal. |
| US43 | Favorite Campaign | Medium | Matilde Fonseca | As a Member I want to favorite a campaign, so I can easily access it later. |
| US54 | View Funded History | Medium | Catarina Oliveira | As a Funder I want to view all campaigns that i have funded in my Profile, so that I can have faster access to them. |
| US61 | Edit Campaign Description | High | Matilde Fonseca | As a Campaign Creator I want to edit my campaign's description, so that I can correct any mistakes. |
| US62 | Edit Campaign Objectives | High | Matilde Fonseca | As a Campaign Creator I want to update my campaign's deadline and funding goal before receiving any donations, so that I can adjust to changing circumstances. |
| US63 | Create Campaign Updates | High | Matilde Fonseca | As a Campaign Creator I want to post updates about my campaign, so that I can keep funders updated on how contributions were used. |
| US64 | Delete Campaign | High | Matilde Fonseca | As a Campaign Creator I want to delete a campaign, so that I can remove outdated or canceled activities. |
| US65 | View Created Campaigns | High | Catarina Oliveira | As a Campaign Creator I want to view all my created campaigns, so that I can better manage my initiatives. |
| US91 | Search User Accounts | High | Micael Rotaru | As an Administrator I want to search user accounts in the admin dashboard, so that I can quickly locate and review a specific account. |
| US92 | Edit User Account | High | Catarina Oliveira | As an Administrator I want to edit user accounts, so that I can correct or update user information when necessary. |
| US93 | Create User Account | High | Micael Rotaru | As an Administrator I want to create new user accounts, so that I can register new users in the system for testing purposes. |
| US95 | Edit Campaign | Medium | Matilde Fonseca | As an Administrator I want to edit a campaign, so that I can correct or update its information. |
| US96 | Remove Campaigns | Medium | Matilde Fonseca | As an Administrator I want to remove inappropriate campaigns, so that the platform maintains integrity. |

#### 1.2. Implemented Web Resources

> Module M01: Authentication 

| Web Resource Reference | URL |
|------------------------|-----|
| R101: Login Form | GET /login |
| R102: Login Action | POST /login |
| R103: Logout Action | POST /logout |
| R104: User Register Form | GET /register |
| R105: User Register Action | POST /register |

> Module M02: Profile

| Web Resource Reference | URL |
|------------------------|-----|
| R201: View User Profile | GET /users/{id_user} |
| R202: Update User Profile | PUT /users/{id_user} |
| R204: Edit User Profile Form | GET /users/{id_user} |

> Module M03: Campaign

| Web Resource Reference | URL |
|------------------------|-----|
| R301: Campaign Creation Form | GET /campaigns/create |
| R302: Campaign Creation Action | POST /campaigns |
| R303: View Campaign in Detail | GET /campaigns/{id_campaign} |
| R304: Update Campaign | PUT /campaigns/{id_campaign} |
| R305: Delete Campaign | DELETE /campaigns/ {id_campaign} |
| R306: Edit Campaign Form | GET /campaigns/{id_campaign}/edit |
| R307: Create Campaign Update Form | GET /campaigns/{id_campaign}/updates/create |
| R308: Campaign Update Creation Action | POST /campaigns/{id_campaign}/updates |

> Module M05: Search

| Web Resource Reference | URL |
|------------------------|-----|
| M502: Search Campaigns API | GET /api/campaigns | 

> Module M06: Favorites and Notifications

| Web Resource Reference | URL |
|------------------------|-----|
| R603: Add Campaign to Favorites Action | POST /campaigns/{id_campaign}/favorite |
| R604: Remove Campaign from Favorites Action | DELETE /campaigns/{id_campaign}/favorite |

> Module M07: Contributions

| Web Resource Reference | URL |
|------------------------|-----|
| R703: Create Contribution to Campaign Form | GET /campaigns/{id_campaign}/contributions/create |
| R704: Create Contribution to Campaign Action | POST /campaigns/{id_campaign}/contributions | 

> Module M09: Administration

| Web Resource Reference | URL |
|------------------------|-----|
| R901: Admin Dashboard | GET /admin |
| R904: Search Users | GET /admin/users |



### 2. Prototype

> Command to start the Docker image from the group's Container Registry.
```bash
docker run -d --name lbaw25155 -p 8001:80 gitlab.up.pt:5050/lbaw/lbaw2526/lbaw25155
```

> User credentials necessary to test all features.

**Normal User:**
- Email: example@gmail.com
- Password: 1234

**Administrator**
- Email: admin@gmail.com
- Password: 1234

> Link to the source code in the group's Git repository.

[HiveFund Source Code](https://gitlab.up.pt/lbaw/lbaw2526/lbaw25155/-/tree/main/hivefund)


---


## Revision history

Changes made to the first submission:
1. Item 1
1. ..

***
GROUP25155, 25/11/2025
 
* Catarina Oliveira, up202308787@up.pt
* Matilde Fonseca, up202306990@up.pt
* Micael Rotaru, up202303869@up.pt (Editor)