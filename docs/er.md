# ER: Requirements Specification Component

To empower people's dreams and bring positive change to communities.

## A1: HiveFund

HiveFund is a web-based crowdfunding platform designed to connect individuals, organizations, and communities who want to fund, launch, and support projects and causes. It offers a unified virtual space where people can discover initiatives from different geographic regions and fields of interest, aligning ideas with resources that can bring them to life. By simplifying the process of creating, managing, and supporting campaigns, the platform encourages the participation from diverse audiences to work together on initiatives meaningful to them.

Visitors can freely explore campaigns and register as Users or Organizations. Registered Users gain access to creating, supporting, and managing campaigns, donating to organizations, and receiving tailored notifications. They also retain full control over their profiles, including the ability to edit personal information and delete their accounts at any time. Funders and Creators extend this engagement by contributing, commenting, and launching campaigns, while Organizations maintain verified profiles, approve associations, and track donations. Unique roles like Birthday Celebrators enable creative and fun personal ways to gather support for causes. Administrators safeguard the platform by moderating content, verifying organizations, and ensuring integrity.

In this way, HiveFund balances user-friendly design with robust functionality. It integrates authentication and account management, offers tools to search and filter campaigns by category, and provides clear roles for all users. By combining simplicity, role-based features, and community-driven engagement, HiveFund establishes itself as a collaborative and trustworthy space for funding and supporting shared goals.

---

## A2: Actors and User stories

This artifact details the actors who will interact with the system and their respective user stories, defining the project's requirements from the perspective of actors.

### 1. Actors

![Screenshot_from_2025-10-27_17-34-07](/docs/images/er/actors.png)

<div align="center">Fig.1 - HiveFund's Actors</div>

| Identifier          | Description                                                                                                                                         |
| ------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| User                | Generic User with access to public information, in particular campaign’s and organization's details, and user’s profiles through the search system. |
| Visitor             | Non-authenticated user that can register himself into the system.                                                                                   |
| Authenticated User  | Authenticated User who can manage their account, including updating or deleting their profile, access their notifications and logout securely.      |
| Member              | Member with access to social and engagement features, such as creating campaigns, favoriting campaigns or organizations, and making donations.      |
| Organization        | Entity that can receive donations, and be associated with one or more campaigns, using their funding externally.                                    |
| Administrator       | Oversees the platform, being responsible for editing/deleting inappropriate content.                                                                |
| Campaign Creator    | Owner of a campaign who can edit its contents, oversee its progress, and engage with supporters.                                                    |
| Funder              | Financial contributor to a campaign, who is able to share feedback and messages of encouragement.                                                   |
| Birthday Celebrator | User celebrating a birthday, who can invite friends to donate to a selected organization.                                                           |
| OAuth API           | External OAuth API able to login or register users into the system.                                                                                 |

<div align="center">Table.1 - HiveFund's Actors Description</div>

### 2. User Stories

#### 2.1. User

| Identifier | Name                      | Type      | Priority | Responsible       | Description                                                                                                                                               |
| ---------- | ------------------------- | --------- | -------- | ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- |
| US01       | View Campaigns            | Prototype | High     | Micael Rotaru     | As a User I want to view created campaigns, so that I can stay informed about the running campaigns.                                                      |
| US02       | View Campaign Details     | Prototype | High     | Liess Aouimeur    | As a User I want to view the details of a campaign, so that I can learn more about the initiative.                                                        |
| US03       | Search Campaigns          | Prototype | High     | Micael Rotaru     | As a User I want to search for specific campaigns, so that I can quickly find campaigns I'm interested in.                                                |
| US04       | View Profiles             | Prototype | High     | Catarina Oliveira | As a User I want to view people’s profiles, so that I can learn more about them.                                                                          |
| US05       | Exact Match Search        | Prototype | High     | Micael Rotaru     | As a User I want to search using exact keywords, so that I can find results with their precise names.                                                     |
| US06       | Full-text Search          | Prototype | High     | Micael Rotaru     | As a User I want to search using incomplete keywords, so that I can find results even when I don't remember the exact wording.                            |
| US07       | View Organizations        | Product   | High     | Micael Rotaru     | As a User I want to view available Organizations, so that I can learn which verified entities I can support.                                              |
| US08       | View Organization Details | Product   | High     | Liess Aouimeur    | As a User I want to view an Organization's profile, so that I can learn more about the Entity.                                                            |
| US09       | Search Organizations      | Product   | High     | Micael Rotaru     | As a User I want to search for specific Organizations, so that I can quickly find Organizations I’m interested in.                                        |
| US010      | Multi-attribute Search    | Product   | High     | Micael Rotaru     | As a User I want to search across titles and descriptions, so that I can find results regardless of where keywords appear.                                |
| US011      | Search Filters            | Product   | High     | Micael Rotaru     | As a User I want to filter search results by category, funding goal range, deadline, or recency so that I can focus on campaigns matching my preferences. |
| US012      | Form Input Placeholders   | Product   | Medium   | Catarina Oliveira | As a User I want to see placeholders in form fields, so that I understand what type of information I need to enter.                                       |
| US013      | Contextual Error Messages | Product   | Medium   | Catarina Oliveira | As a User I want to see error messages when I submit a form incorrectly, so that I know i have made a mistake and how to correct it.                      |
| US014      | Access About Page         | Product   | Medium   | Liess Aouimeur    | As a User I want to access the About page, so that I can better understand the platform’s purpose.                                                        |
| US015      | Access Contact Page       | Product   | Medium   | Liess Aouimeur    | As a User I want to access the Contact Us page, so that I can communicate with the creators and maintainers of the platform.                              |
| US014      | Main Features Page        | Product   | Medium   | Catarina Oliveira | As a User I want to access a Main Features page, so that I can quickly understand the platform’s core functionalities.                                    |
| US015      | Contextual Help           | Product   | Low      | Liess Aouimeur    | As a User I want to access help icons near complex features, so that I can understand how to use them without leaving the page.                           |


<div align="center">Table.2 - User user stories</div>


#### 2.2 OAuth API

| Identifier | Name                       | Type    | Priority | Responsible   | Description                                                                                                                                                   |
| ---------- | -------------------------- | ------- | -------- | ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| US11       | Authenticate Users         | Product | Medium   | Micael Rotaru | As an OAuth API I want to verify the identity of users attempting to sign in through my service, so that only legitimate users can gain access to the system. |
| US12       | Provide Access Credentials | Product | Medium   | Micael Rotaru | As an OAuth API I want to provide the system with user credentials, so that it can grant access to authenticated users.                                       |


<div align="center">Table.3 - OAuth API user stories</div>

#### 2.3 Visitor

| Identifier | Name                     | Type      | Priority | Responsible       | Description                                                                                                                                     |
| ---------- | ------------------------ | --------- | -------- | ----------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| US21       | Register as User         | Prototype | High     | Catarina Oliveira | As a Visitor I want to Register as a User, so that I can create an account and gain access to privileged features.                              |
| US22       | Login                    | Prototype | High     | Catarina Oliveira | As a Visitor I want to Login into the system, so that I have privileged access to the system’s information.                                     |
| US23       | Register as Organization | Product   | High     | Micael Rotaru     | As a Visitor I want to Register as an Organization, so that my entity can be verified and able to receive funds.                                |
| US24       | Recover Password         | Product   | High     | Liess Aouimeur    | As a Visitor I want to recover my password, so that I can access accounts that I have forgotten the credentials.                                |
| US25       | Register with Google     | Product   | Medium   | Catarina Oliveira | As a Visitor I want to register myself into the system with my Google account, so that I dont need to create a new account to use the platform. |
| US26       | Login with Google        | Product   | Medium   | Catarina Oliveira | As a Visitor I want to login with my Google account, so that I authenticate myself into the system.                                             |

<div align="center">Table.4 - Visitor user stories</div>

#### 2.4 Authenticated User

| Identifier | Name                       | Type      | Priority | Responsible       | Description                                                                                                                                         |
| ---------- | -------------------------- | --------- | -------- | ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| US31       | Logout                     | Prototype | High     | Catarina Oliveira | As an Authenticated User I want to Logout, so that I protect myself from unauthorized access.                                                       |
| US32       | View Own Profile           | Prototype | High     | Catarina Oliveira | As an Authenticated User I want to view my own profile, so that I can review my personal information and activity.                                  |
| US33       | Update Display Name        | Prototype | Medium   | Catarina Oliveira | As an Authenticated User I want to change my display name, so that my profile reflects my current identity.                                         |
| US34       | Update Profile Description | Prototype | Medium   | Catarina Oliveira | As an Authenticated User I want to edit my profile description, so that I can share relevant information about myself and explain what I stand for. |
| US35       | Update Profile Picture     | Product   | High     | Catarina Oliveira | As an Authenticated User I want to upload or update my profile picture, so that my profile is more recognizable and personalized.                   |
| US36       | View Notifications         | Product   | High     | Liess Aouimeur    | As an Authenticated User I want to view all my notifications, so that I can quickly access important updates.                                       |
| US37       | Delete Profile             | Product   | Medium   | Catarina Oliveira | As an Authenticated User I want to delete my profile, so that I can remove my public information from the platform.                                 |
| US38       | Mark Notifications as Read | Product   | Medium   | Liess Aouimeur    | As an Authenticated User I want to contribute to mark a notification as read, so that I no longer need to pay attention to it.                      |

<div align="center">Table.5 - Authenticated User user stories</div>


#### 2.5 Member

| Identifier | Name                                         | Type      | Priority | Responsible       | Description                                                                                                                                                                                                  |
| ---------- | -------------------------------------------- | --------- | -------- | ----------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| US41       | Create Campaign                              | Prototype | High     | Matilde Fonseca   | As a Member I want to create a crowdfunding campaign, so that people can support my cause.                                                                                                                   |
| US42       | Donate to Campaign                           | Prototype | High     | Matilde Fonseca   | As a Member I want to contribute to a campaign, so that I support the initiative to reach their goal.                                                                                                        |
| US43       | Favorite Campaign                            | Prototype | Medium   | Catarina Oliveira | As a Member I want to favorite a campaign, so that I can easily access it.                                                                                                                                   |
| US44       | Favorite Organization                        | Product   | Medium   | Catarina Oliveira | As a Member I want to favorite an organization, so that I can easily access it later.                                                                                                                        |
| US45       | Report Campaign                              | Product   | Medium   | Liess Aouimeur    | As a Member I want to report a campaign, so that I can alert administrators about fraudulent campaigns.                                                                                                      |
| US46       | Anonymous Donation                           | Product   | Low      | Matilde Fonseca   | As a Member I want to contribute to a campaign anonymously, so that I can support its motive without sharing my personal data.                                                                               |
| US47       | Donate to Organization                       | Product   | Low      | Matilde Fonseca   | As a Member I want to donate directly to an Organization, so that I can support its motive without contribution to a specific campaign.                                                                      |
| US48       | Favorite Organization Campaign Notifications | Product   | Low      | Catarina Oliveira | As a Member I want to receive a notification when a campaign is created in association to an Organization I have favorited, so that I can quickly discover new initiatives supported from that Organization. |

<div align="center">Table.6 - Member user stories</div>



#### 2.6 Funder

| Identifier | Name                         | Type    | Priority | Responsible    | Description                                                                                                                                       |
| ---------- | ---------------------------- | ------- | -------- | -------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| US51       | Comment on Campaign          | Product | Medium   | Liess Aouimeur | As a Funder I want to comment on a campaign, so that I can further support the campaign.                                                          |
| US52       | Delete Comment               | Product | Medium   | Liess Aouimeur | As a Funder I want to delete my comments under a campaign, so that I can remove content that I no longer associate with.                          |
| US53       | Campaign Update Notification | Product | Medium   | Liess Aouimeur | As a Funder I want to receive a notification when a campaign is updated, so that I can quickly maintain myself informed.                          |
| US54       | View Funded History          | Product | Medium   | Micael Rotaru  | As a Funder I want to view all campaigns that i have funded in my Profile, so that I can have faster access to them.                              |
| US55       | Goal Reached Notification    | Product | Low      | Liess Aouimeur | As a Funder I want to receive notifications when the campaign I have contributed has reached its goal, so that I can stay updated on its success. |

<div align="center">Table.7 - Funder user stories</div>

#### 2.7 Campaign Creator

| Identifier | Name                      | Type      | Priority | Responsible       | Description                                                                                                                                                    |
| ---------- | ------------------------- | --------- | -------- | ----------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| US61       | Edit Campaign Description | Prototype | High     | Matilde Fonseca   | As a Campaign Creator I want to edit my campaign's decription, so that I can correct any mistakes.                                                             |
| US62       | Edit Campaign Objectives  | Prototype | High     | Matilde Fonseca   | As a Campaign Creator I want to update my campaign's deadline and funding goal before receiving any donations, so that I can adjust to changing circumstances. |
| US63       | Campaign Updates          | Prototype | High     | Matilde Fonseca   | As a Campaign Creator I want to post updates about my campaign, so that I can keep funders updated on how contributions were used.                             |
| US64       | Delete Campaign           | Prototype | High     | Matilde Fonseca   | As a Campaign Creator I want to delete a campaign, so that I can remove outdated or canceled activities.                                                       |
| US65       | View Created Campaigns    | Product   | High     | Matilde Fonseca   | As a Campaign Creator I want to view all my created campaigns, so that I can better manage my initiatives.                                                     |
| US66       | Associate Organization    | Product   | High     | Matilde Fonseca   | As a Campaign Creator I want to associate an Organization to my campaign, so that users know the funds will benefit that entity.                               |
| US67       | View Contributions        | Product   | Medium   | Matilde Fonseca   | As a Campaign Creator I want to view contributions to my campaign, so that I can track its progress.                                                           |
| US68       | Contribution Notification | Product   | Medium   | Matilde Fonseca   | As a Campaign Creator I want to receive notifications when a contribution is made on my campaign, so that I can stay updated on its progress in real time.     |
| US69       | Comment Notification      | Product   | Medium   | Liess Aouimeur    | As a Campaign Creator I want to receive notifications when a comment is made on my campaign, so that I can quickly engage with the supporter.                  |
| US610       | Delete Comments           | Product   | Low      | Catarina Oliveira | As a Campaign Creator I want to delete a comment made on my campaign, so that I can remove inappropriate comments.                                             |

<div align="center">Table.8 - Campaign Creator user stories</div>


#### 2.8 Organization
| Identifier | Name                                | Type    | Priority | Responsible    | Description                                                                                                                                                     |
| ---------- | ----------------------------------- | ------- | -------- | -------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| US71       | Organization Dashboard              | Product | High     | Micael Rotaru  | As an Organization I want to access a centralized dashboard showing all information related to me, so that I can efficiently monitor and manage all activities. |
| US72       | Update Organization Contact Details | Product | High     | Micael Rotaru  | As an Organization I want to update my contact email and address, so that supporters can reach us and verify our legitimacy.                                    |
| US73       | View Associated Campaigns           | Product | High     | Micael Rotaru  | As an Organization I want to view campaigns associated with me, in the organization dashboard, so that I can monitor initiatives done on my behalf.             |
| US74       | View Donations                      | Product | Medium   | Micael Rotaru  | As an Organization I want to view recent donations to campaigns associated with me, in the organization dashboard, so that I can track the support.             |
| US75       | View Organization Statistics        | Product | Medium   | Micael Rotaru  | As an Organization I want to view analytics showing total funds raised, number of associated campaigns and total donors, so that I can measure my impact.       |
| US76       | Verification Notification           | Product | Low      | Liess Aouimeur | As an Organization I want to receive a notification when I get verified, so that I know I can be associated with campaigns.                                     |


<div align="center">Table.9 - Organization user stories</div>


#### 2.9 Birthday Celebrator

| Identifier | Name                      | Type       | Priority | Responsible    | Description                                                                                                                                  |
| ---------- | ------------------------- | ---------- | -------- | -------------- | -------------------------------------------------------------------------------------------------------------------------------------------- |
| US81       | Invite Friends            | Innovation | Medium   | Micael Rotaru  | As a Birthday Celebrator I want to invite friends to contribute to an Organization, so that I can gather birthday donations for a cause.     |
| US82       | Suggested Organizations   | Innovation | Medium   | Micael Rotaru  | As a Birthday Celebrator I want to be suggested Organizations to gather funds for, so that I can easily choose one that aligns with my view. |
| US83       | View Friend Contributions | Innovation | Low      | Liess Aouimeur | As a Birthday Celebrator I want to view the contribution history of my invited friends, so that I can track how much I have raised.          |

<div align="center">Table.10 - Birthday Celebrator user stories</div>

#### 2.10 Administrator

| Identifier | Name                          | Type      | Priority | Responsible       | Description                                                                                                                            |
| ---------- | ----------------------------- | --------- | -------- | ----------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| US91       | Search User Accounts          | Prototype | High     | Micael Rotaru     | As an Administrator I want to search user accounts in the admin dashboard, so that I can quickly locate and review a specific account. |
| US92       | Edit User Account             | Prototype | High     | Catarina Oliveira | As an Administrator I want to edit user accounts, so that I can correct or update user information when necessary.                     |
| US93 | Create User Account | Prototype | High | Micael Rotaru | As an Administrator I want to create new user accounts, so that I can register new users in the system for testing purposes. |
| US94       | View Unverified Organizations | Product   | High     | Liess Aouimeur    | As an Administrator I want to view unverified Organizations in the admin dashboard, so that I can verify only trusted entities.        |
| US95       | Edit Campaign                 | Product   | Medium   | Matilde Fonseca   | As an Administrator I want to edit a campaign, so that I can correct or update it's information.                                       |
| US96       | Remove Campaigns              | Product   | Medium   | Matilde Fonseca   | As an Administrator I want to remove inappropriate campaigns, so that the platform maintains integrity.                                |
| US97       | Ban Users                     | Product   | Medium   | Liess Aouimeur    | As an Administrator I want to ban inappropriate users, so that I can prevent misuse of the platform.                                   |
| US98       | Unban Users                   | Product   | Medium   | Liess Aouimeur    | As an Administrator I want to unban users, so that I can correct any mistakes made in the banning process.                             |
| US99       | View Reported Campaigns       | Product   | Low      | Liess Aouimeur    | As an Administrator I want to view reported campaigns, so that I can determine if they should be deleted or suspended.                 |

<div align="center">Table.11 - Administrator user stories</div>


### 3. Supplementary Requirements

#### 3.1. Business rules

| ID | Name | Description |
|----|------|-------------|
| BR01 | Account Deletion Anonymity | Upon account deletion public shared user data is kept, but turned anonymous. |
| BR02 | Campaign Goal and Deadline Lock | Once a campaign has received contributions, its goal and deadline cannot be edited, nor deleted. |
| BR03 | Contribution After Deletion Handling | If a campaign is removed, contributions remain visible in user histories but are marked as invalid. |
| BR04 | Contribution Deadline Constraint | A contribution date must be less than or equal to the campaign’s deadline date. |
| BR05 | Campaign Creator Comments | A campaign’s creator can comment on their own campaign. |
| BR06 | Campaign Creator Report Restriction | A campaign’s creator cannot report their own campaign. |
| BR07 | Campaign Creator Donation Restriction | A campaign's creator cannot donate to their own campaign. |

<div align="center">Table.10 - HiveFund's business rules</div>

#### 3.2. Technical requirements

| ID | Name | Description |
|----|------|-------------|
| TR01 | Availability | The system must maintain an uptime of at least 99% within any 24-hour period. |
| TR02 | Accessibility | The system must be accessible to all users, regardless of their disabilities or browser used. |
| **TR03** | **Usability** | **The system must be simple and user-friendly - HiveFund aims for a seamless user experience with an easy to understand interface, simplifying the platform’s usage for users of all ages and backgrounds.** |
| **TR04** | **Performance** | **The system must respond to user interactions in less than 2 seconds to maintain user attention - It is essential that HiveFund’s system response times are short, in order to keep engagement from the user and maintain them in the platform.** |
| TR05 | Web Application | The platform must be developed as a web application using dynamic web technologies (HTML5, JavaScript, CSS3, PHP). |
| **TR06** | **Portability** | **The server-side system must run across multiple environments - HiveFund must ensure that the server-side system can run across multiple environments and be platform independent, allowing for a greater amount of users to contribute for a cause of their liking** |
| TR07 | Database | The system must use PostgreSQL version 11 or higher, as the database management system. |
| TR08 | Security | The system must protect information from unauthorized users with a secure authentication and verification system. |
| TR09 | Robustness | The system must function correctly in the presence of errors. |
| TR10 | Scalability | The system must handle a growing number of users and their respective actions. |
| TR11 | Ethics | The system must adhere to the ethical principles in the development of software.  |

<div align="center">Table.11 - HiveFund's technical requirements</div>

#### 3.3. Restrictions

| ID | Name | Description |
|----|------|-------------|
| C01 | Deadline | The system should be ready to be used by the end of the semester, to be widely available for the beginning of 2026. |

<div align="center">Table.12 - HiveFund's restrictions</div>



## A3: Information Architecture

This artifact details the organization and presentation of information of the system. It presents navigation paths and important interfaces for the platform.

### 1. Sitemap

![Screenshot_from_2025-11-22_13-51-05](/docs/images/er/sitemap.png)

<div align="center">Fig.2 - HiveFund's Sitemap</div>

### 2. Wireframes

#### UI41: Campaign Details

![Wireframe_Campaign](/docs/images/er/Campaign_page_1_.png.png)

<div align="center">Fig.3 - HiveFund's Campaign Details (UI42) wireframe</div>

#### UI31: View Profile

![image](/docs/images/er/Wireframe_Perfil.png)

<div align="center">Fig.4 - HiveFund's User Profile (UI31) wireframe</div>

## Revision history

Changes made to the first submission:

1. Restructure of Actors model and subsequent user stories.
2. Added breadcrumbs to wireframes and changed some design choices.
3. Changed product vision for a clearer understanding.
4. User story identifier was not unique.
5. Added pages to sitemap.
6. Added admin user story.
---

GROUP25155, 22/11/2025

* Catarina Oliveira, up202308787@up.pt
* Liess Aouimeur, up202206296@up.pt
* Matilde Fonseca, up202306990@up.pt
* Micael Rotaru, up202303869@up.pt (Editor)


