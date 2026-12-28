## FR-AUTH-001 — Google Sign-in

Description: The system shall allow users to sign in using their Google Account.

### Business Behavior:

1. Automatically create a LinkNest account if the user does not have an existing account.
2. Authenticate the user if an existing account is found.
3. Automatically retrieve the user's Name and Email from Google.
4. Save the retrieved information to the user's LinkNest account.


## FR-AUTH-002 — Automatic Profile Creation

Description: The system shall automatically create a user profile when a new account is registered through Google Sign-in.

Requirements:
- Create a profile associated with the newly created user account.
- Automatically populate the profile Name and Email using Google Account information.

## FR-AUTH-004 — Set Password via Email

The system shall send a secure password setup link to the user's registered email address when a new account is created through Google Sign-in.

Expected Result: The user can set a password and subsequently log in using Email and Password.

## FR-AUTH-005 — Resend Password Setup Link

The system shall allow users to request a new password setup link if the previous link has expired.

Expected Result: The system shall send a new secure password setup link to the user's registered email address.

## FR-AUTH-006 — Redirect After Password Setup

The system shall redirect users to the Login Page after successfully setting their password.

## FR-AUTH-007 — Email Verification
- System shall send an email verification link after successful registration.
- The verification link shall expire after 24 hours.
- The user must verify their email address before accessing authenticated features.

## FR-AUTH-008 — Unverified Account Access

The system shall allow users to log in before email verification but restrict access to certain features until their email address is verified.


## FR-AUTH-009 — Resend Verification Email

The system shall allow users to request a new email verification link if the previous link has expired.

## FR-AUTH-010 — User Registration Form

The system shall provide a registration form containing the following fields:
1. Name
2. Email
3. Password
4. Confirm Password

## FR-AUTH-011 — Password Requirements

User Password containing the following fields:
- min 8 characters
- min Uppercase Letter 1  (A–Z)
- min Lowercase Letter 1  (a–z)
- min Number 1  (0–9)

## FR-AUTH-013 — Forgot Password (OTP)

The system shall allow users to reset their password by verifying an OTP sent to their registered email address.

## FR-AUTH-014 — User Logout

The system shall allow authenticated users to log out. After successful logout, the system shall invalidate the current session and redirect the user to the Home Page.

## FR-PROFILE-001 — Update Name

The system shall allow authenticated users to update their profile name at any time.

## FR-PROFILE-002 — Automatic Profile Creation

The system shall automatically create a user profile when a new account is registered using Email and Password.

## FR-PROFILE-002 — Global Name Update

The system shall display the user's updated name across all areas of the application.
- Profile
- Posts
- Comments
- Notifications
- Other areas displaying the user's name

## FR-PROFILE-003 — Manage Bio

The system shall allow authenticated users to add, edit, and delete their profile bio at any time.

## FR-PROFILE-004 — Manage Location

The system shall allow authenticated users to add, edit, and delete their profile location.

## FR-PROFILE-005 — Manage Avatar

The system shall allow authenticated users to upload, change, and remove their profile avatar. A default avatar shall be displayed when no custom avatar is uploaded.

## FR-PROFILE-005 — Manage Avatar (Updated)
- Default Avatar 
- Upload / Change / Remove 
- Allowed formats: JPG, JPEG, PNG, WebP.
- Maximum file size: 2 MB.
- Display shape: Circle.

## FR-PROFILE-006 — Manage Profile Visibility

The system shall allow authenticated users to change their profile visibility between Public and Private at any time.

## FR-PROFILE-007 — Manage Skills

The system shall allow authenticated users to add, edit, and delete skills in their profiles.

## FR-PROFILE-007 — Manage Skills (Updated)
- User က Skill ကို Add / Edit / Delete လုပ်နိုင်မယ်။
- Skill တစ်ခုမှာ Skill Name တစ်ခုတည်း ပါမယ်။
- ဥပမာ Laravel, Vue.js, MySQL။
- Proficiency Level နဲ့ Years of Experience မပါဝင်ပါ။

## FR-PROFILE-007 — Manage Skills (Updated)
- Add / Edit / Delete Skills လုပ်နိုင်မယ်။
- Skill Name တစ်ခုတည်းသာ သိမ်းမယ်။
- User တစ်ယောက်ရဲ့ Profile ထဲမှာ Skill Name တူတာ ထပ်ထည့်လို့မရဘူး။
- ဥပမာ Laravel ထည့်ပြီးသားဆိုရင် Laravel ထပ်ထည့်လို့မရဘူး။

## FR-PROFILE-008 — Manage Work Experience

The system shall allow authenticated users to add, edit, and delete work experience entries in their profiles.

## FR-PROFILE-008 — Manage Work Experience (Updated)

Work Experience တစ်ခုမှာ အောက်ပါ Fields တွေ ပါဝင်မယ်။
1. Company Name
2. Job Title
3. Start Date
4. End Date
5. Description
6. Location

## FR-PROFILE-008 — Manage Work Experience (Updated)
- Work Experience မှာ Company Name, Job Title, Start Date, End Date, Description, Location ပါဝင်မယ်။
- I currently work here Checkbox ပါမယ်။
- Checkbox ကို Check လုပ်ထားရင် End Date ကို NULL ထားမယ်။
- Checkbox ကို Uncheck လုပ်ထားရင် End Date ထည့်ရမယ်။

## FR-PROFILE-008 — Manage Work Experience (Updated)
- Add / Edit / Delete လုပ်နိုင်မယ်။
- Fields: Company Name, Job Title, Start Date, End Date, Description, Location။
- I currently work here Checkbox ပါမယ်။
- Current Job ဖြစ်ရင် End Date ကို NULL ထားမယ်။
- User ကိုယ်တိုင် Experience တွေရဲ့ Display Order ကို ပြောင်းနိုင်မယ်။

## FR-PROFILE-009 — Manage Education

The system shall allow authenticated users to add, edit, and delete education entries in their profiles.

## FR-PROFILE-009 — Manage Education (Updated)

Education တစ်ခုမှာ အောက်ပါ Fields တွေ ပါဝင်မယ်။
1. Institution Name
2. Degree
3. Field of Study
4. Start Date
5. End Date
6. Description
7. Location

## FR-PROFILE-009 — Manage Education (Updated)
- Education မှာ Fields 7 ခု ပါဝင်မယ်။
- I am currently studying here Checkbox ပါမယ်။
- Checkbox ကို Check လုပ်ထားရင် End Date ကို NULL ထားမယ်။
- Checkbox ကို Uncheck လုပ်ထားရင် End Date ထည့်ရမယ်။
- Add / Edit / Delete လုပ်နိုင်မယ်။

## FR-PROFILE-009 — Manage Education (Updated)
- Add / Edit / Delete လုပ်နိုင်မယ်။
- Fields: Institution Name, Degree, Field of Study, Start Date, End Date, Description, Location။
- I am currently studying here Checkbox ပါမယ်။
- လက်ရှိတက်နေဆဲဆိုရင် End Date ကို NULL ထားမယ်။
- User ကိုယ်တိုင် Education တွေရဲ့ Display Order ကို ပြောင်းနိုင်မယ်။

## FR-PROFILE-010 — Manage Projects

FR-PROFILE-010 — Manage Projects (Updated)
- Add / Edit / Delete လုပ်နိုင်မယ်။
- Project Fields 7 ခု ပါဝင်မယ်။
- Current Project အတွက် Checkbox ပါမယ်။
- Technologies အများကြီး ရွေးနိုင်မယ်၊ အသစ်လည်း Add လုပ်နိုင်မယ်။
- User ကိုယ်တိုင် Project Display Order ပြောင်းနိုင်မယ်။


## FR-PROFILE-011 — Manage Social Media Links

The system shall allow authenticated users to add, edit, and delete social media links in their profiles.

## FR-PROFILE-013 — Preview Public Profile

The system shall allow users to preview their profiles as they appear to other visitors.
- User က ကိုယ့် Profile ကို Public User မြင်ရမယ့်ပုံစံအတိုင်း Preview ကြည့်နိုင်မယ်။
- Profile က Private ဖြစ်နေပါက Private Profile ရဲ့ Visibility Rules ကို လိုက်နာရမယ်။

## FR-PROFILE-014 — Custom Profile URL

The system shall provide each user with a unique username-based profile URL.

## FR-PROFILE-015 — Manage Username

The system shall allow authenticated users to change their usernames at any time.
- Username ကို အချိန်မရွေး ပြောင်းနိုင်မယ်။
- Username အသစ်က Unique ဖြစ်ရမယ်။
- Username ပြောင်းလိုက်ရင် Profile URL လည်း ပြောင်းမယ်။

## FR-PROFILE-015 — Manage Username (Updated)
- Username ကို အချိန်မရွေး ပြောင်းနိုင်မယ်။
- Username က Unique ဖြစ်ရမယ်။
- Allowed Characters:
  - English Letters (A-Z, a-z)
  - Numbers (0-9)
  - Underscore (_)
- Dot (.) နဲ့ Hyphen (-) ကို ခွင့်မပြုပါ။

## FR-PROFILE-015 — Manage Username (Updated)
Requirement	Rule
Minimum Length	5 characters
Maximum Length	20 characters
Allowed Characters	A–Z, a–z, 0–9, _
Unique	Yes
Change Username	Anytime
Dot / Hyphen	Not Allowed

## FR-PROFILE-016 — Redirect Old Profile URL

The system shall redirect a user's previous profile URL to their current profile URL after a username change.

## FR-POST-001 — Manage Own Posts

The system shall allow authenticated users to create, edit, and delete their own posts. Users shall not be allowed to edit or delete posts created by other users.

## FR-POST-002 — Post Content

The system shall allow authenticated users to create posts containing text, images, and videos.

## FR-POST-003 — Multiple Media Upload

The system shall allow users to upload multiple images and videos in a single post.
- Multiple Images: Allowed
- Multiple Videos: Allowed

## FR-POST-003 — Multiple Media Upload (Updated)
Requirement	Rule
Image Upload	Allowed
Video Upload	Allowed
Mixed Media	Allowed
Maximum Media Count	5 files per post

## FR-POST-004 — Image Upload Formats

The system shall support common image formats for post media uploads.

## FR-POST-004 — Image Upload Formats

The system shall support common image formats for post media uploads.

## FR-POST-005 — Video Upload Formats

The system shall support common video formats for post media uploads.

မှတ်ချက်: Development မလုပ်ခင် MP4, WebM, MOV စတဲ့ Format တွေထဲက ဘယ် Format တွေကို အမှန်တကယ် Support လုပ်မလဲဆိုတာ Whitelist သတ်မှတ်ဖို့လိုပါတယ်။

## FR-POST-006 — Post Text Requirement
- Every post must contain text content.
- Text-only post is allowed.
- Text + Image is allowed.
- Text + Video is allowed.
- Text + Image + Video is allowed.
- Media-only post is not allowed.

## FR-POST-007 — Post Text Length
- Minimum: 1 character
- Empty text: Not allowed
- Text-only post: Allowed
- Text + Media: Allowed

## FR-POST-001 — Manage Own Posts (Updated)
- User can Create, Edit, and Delete their own posts.
- User can Edit their posts at any time after publishing.
- User cannot Edit or Delete other users' posts.

## FR-POST-001 — Manage Own Posts (Updated)
- User can Create, Edit, and Delete their own posts.
- User can Edit posts at any time.
- User cannot Edit or Delete other users' posts.
- Deleted posts are Soft Deleted.
- Soft Deleted posts are hidden from normal users but remain in the database.

## FR-POST-008 — Restore Deleted Post
- Owner can view their own deleted posts.
- Owner can restore a deleted post.
- Restored posts become visible again according to the Profile Visibility rules.
- User cannot restore another user's deleted posts.

## FR-POST-009 — Deleted Post Retention
- Soft Deleted posts will be retained for 7 days.
- After 7 days, the system will permanently delete the posts.
- Owner can restore deleted posts within the 7-day retention period.
- After permanent deletion, the post cannot be restored.

## FR-POST-010 — Delete Confirmation
- When a user clicks Delete, the system displays a confirmation dialog.
- Message: "Are you sure you want to delete this post?"
- If the user confirms, the post is Soft Deleted.
- If the user cancels, the post remains unchanged.

## FR-POST-011 — Post Edit History
- The system stores only the latest version of a post.
- Previous versions are not retained.
- Editing a post overwrites its existing content.

## FR-POST-012 — Post Date Display
- Display the Post Created Date.
- If the post has been edited, display an Edited label.
- Do not display the exact Updated Date.

## FR-POST-013 — Post Sorting
- Posts are displayed in descending order by creation date.
- Newest posts appear first.
- Older posts appear below newer posts.

## FR-POST-014 — Feed Pagination
- Initially load the first batch of posts.
- Automatically load more posts when the user scrolls near the bottom.
- No need to click a Load More button.
- Posts remain sorted by Newest First.

## FR-POST-015 — Feed Post Visibility
- Display posts from users the logged-in user follows.
- Also display posts from other users with Public Profiles.
- Private Profile posts must not appear in the feed.
- Posts are sorted by Newest First.
- Infinite Scroll is used to load more posts.

## FR-POST-016 — Guest User Feed Access
- Guest users can view Public Posts.
- Guest users can view post content and media.
- Guest users cannot Like, Comment, or Follow without logging in.
- The system redirects or prompts guests to Login when they attempt restricted actions.

## FR-POST-016 — Guest User Feed Sorting
- Guest users see Public Posts only.
- Posts are sorted based on popularity.
- Logged-in users continue to see Newest First.

## FR-POST-017 — Popularity-Based Sorting (Updated)
- Popularity ကို နောက်ဆုံး ၇ ရက်အတွင်း တင်ထားတဲ့ Public Posts တွေအတွက်သာ တွက်ချက်မယ်။
- Calculation အတွက် Like Count + Comment Count + Share Count ကို အသုံးပြုမယ်။
- အဟောင်းဆုံး ၇ ရက်ကျော်သွားတဲ့ Post တွေက Popularity Ranking ထဲမှာ မပါဝင်တော့ဘူး။

## FR-POST-017 — Guest Popularity Feed (Updated)
- Guest Feed မှာ နောက်ဆုံး ၇ ရက်အတွင်း တင်ထားတဲ့ Public Posts တွေကိုသာ ပြမယ်။
- Like Count + Comment Count + Share Count အပေါ် အခြေခံပြီး Popularity Ranking စီမယ်။
- ၇ ရက်ထက်ဟောင်းတဲ့ Post တွေကို Guest Feed မှာ မပြတော့ဘူး။

## FR-POST-018 — Popularity Tie-Breaker
- Primary Sorting: Popularity Score (Highest First)
- Secondary Sorting: Created Date (Newest First)

## FR-POST-019 — Post Media Display
- Display post media using Carousel Layout.
- Users can navigate between images and videos using slide controls.
- Supports up to 5 media files per post.
- Supports mixed Image + Video content.


## FR-POST-020 — Carousel Navigation
- Desktop: Previous / Next Arrow Buttons.
- Mobile: Swipe / Touch Navigation.
- Both methods are supported.

## FR-POST-021 — Video Playback
- Videos do not play automatically.
- Users must click the Play button to start playback.
- Audio is enabled according to the user's device settings.

## R-POST-022 — Custom Video Controls
- LinkNest မှာ ကိုယ်ပိုင် Video Player UI ကို Design လုပ်မယ်။
- Browser ရဲ့ Default Video Controls ကို တိုက်ရိုက်အသုံးမပြုဘူး။
- Control အသေးစိတ်တွေကို UI/UX Design အဆင့်မှာ သတ်မှတ်မယ်။

## FR-POST-023 — Video Fullscreen
- Videos can only be played within the Post Feed.
- Fullscreen playback is not supported.
- Video controls will use LinkNest's Custom UI.

## FR-POST-024 — Image Preview
- User can click an image to open Lightbox.
- Display the image in a larger view at the center of the screen.
- User can close the Lightbox and return to the Feed.

## FR-POST-025 — Lightbox Navigation
- Users can navigate between images using Previous / Next buttons.
- Lightbox displays one image at a time.
- Navigation stays within the same post's images.

## FR-POST-026 — Image Zoom
- Lightbox displays images without Zoom In / Zoom Out functionality.
- Users can still navigate using Previous / Next buttons.

## FR-POST-027 — Post Content Display
- Feed မှာ Post Text ကို အစပိုင်းပဲ ပြမယ်။
- စာသားရှည်နေရင် Read More ကို ပြမယ်။
- User က Read More နှိပ်မှ Full Text ကို ကြည့်နိုင်မယ်။

## FR-POST-027 — Post Content Display (Updated)
- Feed မှာ ပထမဆုံး 100 characters ကို ပြမယ်။
- Text က 100 characters ကျော်ရင် Read More ပြမယ်။
- Read More နှိပ်ရင် Full Text ကို ပြမယ်။

## FR-POST-028 — Read More / Read Less
- Default: ပထမဆုံး 100 characters ပဲ ပြမယ်။
- Read More: Full Text ပြမယ်။
- Read Less: မူလ 100 characters Preview ကို ပြန်ခေါက်မယ်။

## FR-POST-029 — Individual Post Page
- Every post has a unique URL.
- Example: linknest.com/posts/123
- Users can open and view a post on its own page.
- Post Sharing အတွက်လည်း ဒီ URL ကို အသုံးပြုနိုင်မယ်။

## FR-POST-030 — Individual Post Access
- Guest users cannot access individual post pages.
- Login is required to view a post's individual URL.
- Public Posts တွေကို Home Feed မှာတော့ Guest User ကြည့်နိုင်သေးတယ်။
- Private Profile Posts တွေကို ခွင့်ပြုထားသူများသာ ကြည့်နိုင်မယ်။

## FR-POST-031 — Post URL Format
- Post URL format: linknest.com/@username/posts/{post_id}
- ဥပမာ linknest.com/@zawshein/posts/123
- URL မှာ Owner ရဲ့ Username နဲ့ Post ID ပါဝင်မယ်။

## FR-POST-032 — Post URL Redirect
- Username ပြောင်းလဲတဲ့အခါ Post URL အသစ်ကို Username အသစ်နဲ့ Update လုပ်မယ်။
- Old Post URL ကို ဝင်လာရင် New Post URL ဆီ အလိုအလျောက် Redirect လုပ်မယ်။
- Post ID က မပြောင်းလဲဘူး။

## FR-POST-033 — Individual Post Visibility
- User can choose Public or Private visibility for each post.
- User can change post visibility after publishing.
- Post Visibility ကို Profile Visibility နဲ့ သီးခြားစီ သတ်မှတ်နိုင်မယ်

## FR-POST-034 — Public Post on Private Profile
- Private Profile ပိုင်ရှင်လည်း Public Post တင်နိုင်မယ်။
- Public Post ကို Guest User အပါအဝင် လူတိုင်းကြည့်နိုင်မယ်။
- Private Post ကို Owner သာ ကြည့်နိုင်မယ်။
- Post Visibility က Profile Visibility နဲ့ သီးခြားဖြစ်မယ်။

## FR-POST-035 — Private Post Access
- Only the post owner can view a Private Post.
- Other users cannot view it, including followers.
- Private Posts are excluded from public feeds.
- Guests cannot access Private Posts.

## FR-POST-036 — Default Post Visibility
- New posts default to Public visibility.
- User can manually change visibility to Private before publishing.
- User can change visibility after publishing.

## FR-POST-037 — Post Visibility Update
- Public ↔ Private ပြောင်းလဲမှုကို ချက်ချင်း Apply လုပ်မယ်။
- Feed Refresh လုပ်တဲ့အခါ Visibility အသစ်အတိုင်း ပြသမယ်။
- Confirmation Dialog မလိုအပ်ပါ။

## FR-POST-038 — Private Post URL Access
- Owner can access their own Private Post.
- Other users attempting to access a Private Post URL are redirected to the Login Page.
- After login, the system must still verify ownership before displaying the post.

## FR-POST-039 — Instant Post Publishing
- User clicks Publish.
- System validates the post content and media.
- If validation succeeds, the post is published immediately.
- No Preview / Confirmation step is required.

## FR-POST-040 — Post Draft
- The system does not support saving posts as drafts.
- Users must publish posts directly.
- Unpublished content is not saved as a draft.

## FR-POST-041 — Media Upload Loading State
- Display a Loading Indicator while uploading images or videos.
- Do not display upload percentage or progress bar.

## FR-POST-042 — Media Upload Failure
- Display an error message when media upload fails.
- Allow users to retry uploading the failed media.
- Do not automatically cancel the entire post.

## FR-POST-043 — Remove Uploaded Media
- Users can remove uploaded images or videos before publishing.
- Removing media does not cancel the entire post.
- Users can upload replacement media if needed.

## FR-POST-044 — Edit Published Post Media
- Owner can add new images or videos.
- Owner can remove existing media.
- Owner can replace existing media.
- Maximum 5 media files per post ကို ဆက်လက်လိုက်နာရမယ်။
- Media changes are saved when the post is updated.


## FR-POST-045 — Media Ordering
- Users can rearrange images and videos using Drag & Drop.
- The selected order is saved with the post.
- Carousel နဲ့ Lightbox မှာလည်း သတ်မှတ်ထားတဲ့ order အတိုင်း ပြသမယ်။

## FR-LIKE-001 — Like Permission
- Only authenticated users can Like posts.
- Guest users can view Like Count but cannot Like or Unlike.
- Unverified users can Like / Unlike (အရင် Authentication ဆုံးဖြတ်ချက်အတိုင်း)။

## FR-LIKE-002 — Like / Unlike Behavior
- First click: Like the post.
- Second click: Unlike the post.
- User can toggle Like / Unlike anytime.
- Like Count updates accordingly.

## FR-LIKE-003 — Unique Like Rule
- Each user can Like a post only once.
- Duplicate Likes are not allowed.
- Unlike လုပ်ပြီးမှ ပြန် Like လုပ်နိုင်မယ်။
- Database မှာ user_id + post_id ကို Unique Constraint သတ်မှတ်နိုင်တယ်။

## FR-LIKE-004 — Like Count Display

Like Count ကို အတိုကောက် Format နဲ့ ပြသမယ်။

ဥပမာ -
- 999
- 1K
- 1.2K
- 10K
- 1.5M

## FR-LIKE-005 — Like List Visibility
- Like Count ကိုသာ ပြသမယ်။
- Like Count ကိုနှိပ်လည်း Like လုပ်ထားတဲ့ Users List ကို ကြည့်လို့မရဘူး။
- ဘယ်သူ Like လုပ်ထားလဲဆိုတာ Public မပြသဘူး။

## FR-LIKE-007 — Like Notification
- တခြား User တစ်ယောက်က ကိုယ့် Post ကို Like လုပ်ရင် Post Owner ဆီ Notification ပို့မယ်။
- ကိုယ့် Post ကို ကိုယ်တိုင် Like လုပ်တာအတွက် Notification မပို့ဘူး။

## FR-LIKE-008 — Unlike Notification
- Unlike လုပ်တဲ့အခါ Notification မပို့ဘူး။
- Like လုပ်တဲ့အခါမှာသာ Post Owner ဆီ Notification ပို့မယ်။

## FR-LIKE-009 — Like Notification History
- Like လုပ်တိုင်း Notification အသစ်ဖန်တီးမယ်။
- Unlike လုပ်တာအတွက် Notification မပို့ဘူး။
- Like → Unlike → Like ပြန်လုပ်ရင် Like Notification နှစ်ခု ရှိမယ်။

## FR-LIKE-010 — Own Post Like
- User က ကိုယ့် Post ကို ကိုယ်တိုင် Like လုပ်နိုင်မယ်။
- ကိုယ့် Post ကို Like လုပ်တဲ့အခါ Like Count တိုးမယ်။
- ကိုယ့်ကိုယ်ကို Like Notification မပို့ဘူး။

## FR-LIKE-011 — Like Records After Post Deletion
- Post ကို Delete လုပ်တဲ့အခါ Like Records တွေပါ ဖျက်မယ်။
- Post ကို Restore လုပ်ရင် အရင် Like Records တွေ ပြန်မရတော့ဘူး။
- Like Count က 0 ဖြစ်မယ်။

## FR-LIKE-012 — Like Button UI
- မ Like ရသေးရင် Outline Heart  ပြမယ်။
- Like လုပ်ပြီးရင် Filled Heart  ပြမယ်။
- Unlike လုပ်ရင် Outline Heart ပြန်ပြမယ်။

## FR-LIKE-013 — Like Button Animation
- Like လုပ်တဲ့အခါ Heart ကို Pop / Scale Animation ပြမယ်။
- Unlike လုပ်တဲ့အခါလည်း သေးငယ်တဲ့ Animation နဲ့ Outline Heart ပြန်ပြမယ်။

## FR-LIKE-014 — Double Click Protection
- Like / Unlike Request Processing ဖြစ်နေချိန်မှာ Button ကို ခဏ Disable လုပ်မယ်။
- Request ပြီးသွားမှ ပြန်နှိပ်နိုင်မယ်။
- Backend မှာလည်း Duplicate Like မဖြစ်အောင် Unique Constraint ထားသင့်တယ်။

## FR-COMMENT-001 — Nested Comments
- User တစ်ယောက်က Post တစ်ခုမှာ Comment ရေးနိုင်မယ်။
- အခြား User တွေက အဲဒီ Comment အောက်မှာ Reply ပြန်ရေးနိုင်မယ်။
- Reply ကို မူရင်း Comment နဲ့ ချိတ်ဆက်ထားမယ်။

## FR-COMMENT-002 — Unlimited Reply Levels
- Comment → Reply → Reply to Reply စသဖြင့် အဆင့်ဆင့် Reply ရေးနိုင်မယ်။
- Reply တစ်ခုစီမှာ Parent Comment ကို ချိတ်ဆက်ထားမယ်။
- Database မှာ parent_id ကို အသုံးပြုနိုင်တယ် (NULL ဆိုရင် Main Comment ဖြစ်မယ်)။

## FR-COMMENT-003 — Comment Permission
- Login ဝင်ထားသူတိုင်း Comment ရေးနိုင်မယ်။
- Email Verified ဖြစ်ပြီး/မပြီး ကန့်သတ်ချက်မရှိဘူး။
- Guest User တွေက Comment ရေးလို့မရဘူး၊ ဖတ်လို့ပဲရမယ်။

## FR-COMMENT-004 — Comment Ownership
- User က ကိုယ်ရေးထားတဲ့ Comment ကို Edit လုပ်နိုင်မယ်။
- ကိုယ်ရေးထားတဲ့ Comment ကို Delete လုပ်နိုင်မယ်။
- အခြား User ရဲ့ Comment ကို Edit / Delete လုပ်လို့မရဘူး။

## FR-COMMENT-005 — Comment Edit Time Limit
- ကိုယ်ရေးထားတဲ့ Comment ကို အချိန်မရွေး Edit လုပ်နိုင်မယ်။
- Edit လုပ်ဖို့ Time Limit မရှိဘူး။

## FR-COMMENT-006 — Parent Comment Deletion
- Parent Comment ကို Delete လုပ်ရင် သူ့ရဲ့ Reply အားလုံးကိုပါ Delete လုပ်မယ်။
- Nested Reply တွေ အဆင့်ဘယ်လောက်ရှိရှိ အားလုံးပါဝင်မယ်။
- Database မှာ Recursive Delete သို့မဟုတ် သင့်လျော်တဲ့ Relationship Handling လုပ်ဖို့လိုမယ်။

## FR-COMMENT-007 — Comment Deletion Type
- Comment ကို Delete လုပ်တာနဲ့ အပြီးဖျက်မယ်။
- Restore ပြန်လုပ်လို့မရဘူး။
- Parent Comment ကို Delete လုပ်ရင် Nested Replies အားလုံးကိုပါ Permanent Delete လုပ်မယ်။

## FR-COMMENT-008 — Comment Character Limit
- Minimum: 1 character
- Maximum: 500 characters
- Empty Comment ခွင့်မပြုဘူး။
- Whitespace သက်သက်ကိုလည်း Empty အဖြစ် သတ်မှတ်သင့်တယ်။

## FR-COMMENT-009 — Comment Count Calculation
- Main Comments အားလုံးကို ရေတွက်မယ်။
- Nested Replies အားလုံးကိုလည်း ရေတွက်မယ်။
- ဥပမာ Main Comments 3 ခု + Replies 7 ခု = 10 Comments။

## FR-COMMENT-010 — Comment Sorting
- Main Comments ကို Oldest First ပြမယ်။
- အရင်ရေးထားတဲ့ Comment က အပေါ်ဆုံးမှာ ရှိမယ်။
- Nested Replies တွေမှာလည်း Oldest First သုံးမယ်။

## FR-COMMENT-011 — Comment Like System
- Comment တစ်ခုချင်းစီကို Like / Unlike လုပ်နိုင်မယ်။
- Logged-in Users ပဲ အသုံးပြုနိုင်မယ်။
- Guest Users က Comment Like Count ကိုသာ ကြည့်နိုင်မယ်။

## FR-COMMENT-012 — Comment Like Notification
- တခြား User တစ်ယောက်က ကိုယ့် Comment ကို Like လုပ်ရင် Comment Owner ဆီ Notification ပို့မယ်။
- ကိုယ့် Comment ကို ကိုယ်တိုင် Like လုပ်တာအတွက် Notification မပို့ဘူး။

## FR-COMMENT-013 — Reply Notification
- တခြား User တစ်ယောက်က ကိုယ့် Comment ကို Reply ရေးရင် မူရင်း Comment Owner ဆီ Notification ပို့မယ်။
- ကိုယ့် Comment ကို ကိုယ်တိုင် Reply လုပ်တာအတွက် Notification မပို့ဘူး။
- Nested Reply အဆင့်ဆင့်မှာလည်း မိမိ Reply ကို တိုက်ရိုက် Reply လုပ်သူဆီ Notification ပို့မယ်။

## FR-COMMENT-014 — Own Comment Like
- User က ကိုယ့် Comment ကို ကိုယ်တိုင် Like လုပ်နိုင်မယ်။
- Like Count တိုးမယ်။
- ကိုယ့်ကိုယ်ကို Like Notification မပို့ဘူး။

## FR-COMMENT-015 — Comment Edit History
- နောက်ဆုံး Edit လုပ်ထားတဲ့ Content ပဲ သိမ်းမယ်။
- Previous Content တွေကို History အနေနဲ့ မသိမ်းဘူး။
- Edit လုပ်ထားကြောင်း Edited Label ပြသနိုင်မယ်။

## FR-COMMENT-016 — Comment Content Type
- Comment မှာ Text သာ ရေးနိုင်မယ်။
- Image Upload မပါဘူး။
- Video Upload မပါဘူး။

## FR-COMMENT-017 — Comment Pagination
- အစပိုင်းမှာ Main Comments 5 ခု ပြမယ်။
- ကျန်တဲ့ Comments တွေအတွက် Load More ပြမယ်။
- Load More နှိပ်ရင် နောက်ထပ် Comments တွေ ထပ်ပြမယ်။
- Sorting က Oldest First အတိုင်းပဲ ဖြစ်မယ်။

## FR-COMMENT-018 — Nested Replies Pagination
- Main Comment တစ်ခုအောက်မှာ Replies 3 ခုကို အစပိုင်းပြမယ်။
- ကျန်တဲ့ Replies တွေအတွက် View More Replies ပြမယ်။
- နှိပ်လိုက်ရင် နောက်ထပ် Replies တွေ ပြမယ်။
- Reply Sorting က Oldest First ဖြစ်မယ်။

## FR-COMMENT-019 — Comment Count Display

- Short Format

## FR-COMMENT-020 — Notification After Comment Deletion
- Comment Delete လုပ်ပြီးလည်း အရင်ရရှိထားတဲ့ Notifications တွေကို ဆက်သိမ်းထားမယ်။
- Notification ကိုနှိပ်တဲ့အခါ Original Comment မရှိတော့ကြောင်း ပြမယ်။
- Deleted Comment ကို ပြန်ဖတ်လို့မရဘူး။

## FR-COMMENT-020 — Notification After Comment Deletion
- Comment Delete လုပ်ပြီးလည်း အရင်ရရှိထားတဲ့ Notifications တွေကို ဆက်သိမ်းထားမယ်။
- Notification ကိုနှိပ်တဲ့အခါ Original Comment မရှိတော့ကြောင်း ပြမယ်။
- Deleted Comment ကို ပြန်ဖတ်လို့မရဘူး။

## FR-COMMENT-022 — Comment Delete Confirmation
- Delete Button နှိပ်တာနဲ့ Comment ကို ချက်ချင်း Permanent Delete လုပ်မယ်။
- Confirmation Dialog မပြဘူး။
- Parent Comment ကို Delete လုပ်ရင် Nested Replies အားလုံးပါ ဖျက်မယ်။

## FR-COMMENT-023 — Comment Like Count Display
- Comment Like Count ကို Exact Number နဲ့ပြမယ်။
- Short Format 

## FR-COMMENT-024 — Comment Like Button UI
- Not Liked: Outline Heart
- Liked: Filled Heart
- Post Like နဲ့ Comment Like UI ကို တူညီစေမယ်။

## FR-COMMENT-025 — Comment Like Animation
- Comment Like / Unlike လုပ်တဲ့အခါ Animation မပါဘူး။
- Outline Heart ↔ Filled Heart ပဲ ပြောင်းမယ်။
- Post Like Animation နဲ့ Comment Like Animation မတူဘူး။

## FR-COMMENT-026 — Comment Like Double Click Protection
- Like / Unlike Request Processing ဖြစ်နေချိန် Heart Button ကို Disable လုပ်မယ်။
- Request ပြီးမှ ပြန်နှိပ်နိုင်မယ်။
- Backend မှာလည်း Duplicate Like မဖြစ်အောင် Unique Constraint ထားမယ်။

## FR-COMMENT-027 — Unique Comment Like Rule
- User တစ်ယောက်က Comment တစ်ခုကို တစ်ကြိမ်ပဲ Like လုပ်နိုင်မယ်။
- Unlike လုပ်ပြီးမှ ပြန် Like လုပ်နိုင်မယ်။
- Duplicate Like မဖြစ်ရဘူး။
- Database မှာ user_id + comment_id Unique Constraint ထားနိုင်တယ်။

## FR-COMMENT-028 — Comment Like Count Update
- Like လုပ်ရင် Count ချက်ချင်းတိုးမယ်။
- Unlike လုပ်ရင် Count ချက်ချင်းလျော့မယ်။
- Page Refresh လုပ်စရာမလိုဘူး။

## FR-COMMENT-029 — Comment Like Notification History
- Comment ကို Like လုပ်တဲ့အခါ Notification ဖန်တီးမယ်။
- Unlike လုပ်ပြီး ပြန် Like လုပ်ရင် Notification အသစ်မဖန်တီးဘူး။
- အရင် Notification ကို Update လုပ်မယ်။

## FR-COMMENT-030 — Own Comment Like
- ကိုယ့် Comment ကို ကိုယ်တိုင် Like လုပ်နိုင်မယ်။
- Like Count တိုးမယ်။
- ကိုယ့်ကိုယ်ကို Notification မပို့ဘူး။

## FR-COMMENT-031 — Like Records After Comment Deletion
- Comment ကို Delete လုပ်တဲ့အခါ Like Records တွေပါ Permanent Delete လုပ်မယ်။
- Like Count ကို ပြန်ကြည့်လို့မရတော့ဘူး။
- Parent Comment ကို Delete လုပ်ရင် Nested Replies နဲ့ သူတို့ရဲ့ Like Records တွေပါ ဖျက်မယ်။

## FR-COMMENT-032 — Comment Count After Deletion
- Comment Delete လုပ်တာနဲ့ Comment Count ချက်ချင်း Update လုပ်မယ်။
- Parent Comment နဲ့ Nested Replies အားလုံးကို Delete လုပ်ရင် အားလုံးရဲ့ Count ကို လျှော့မယ်။
- Page Refresh လုပ်စရာမလိုဘူး။

## FR-COMMENT-033 — Notification After Comment Deletion
- Comment Delete လုပ်ပြီးနောက် သက်ဆိုင်ရာ Notifications တွေကို ဆက်သိမ်းထားမယ်။
- Notification ထဲမှာ Original Comment Text ကို မပြတော့ဘူး။
- This comment has been deleted. လို့ပဲ ပြမယ်။

## FR-COMMENT-034 — Dynamic Comment Author Information
- User က Profile Name ပြောင်းရင် အရင်ရေးထားတဲ့ Comments တွေမှာပါ Name အသစ်ပြမယ်။
- Avatar ပြောင်းရင်လည်း Comment အဟောင်းတွေမှာ Avatar အသစ်ပြမယ်။
- Comment မှာ Name / Avatar ကို သီးခြား Copy သိမ်းမထားဘဲ User Relationship ကနေ ယူမယ်။

## FR-COMMENT-035 — Comment Author Profile Navigation
- Comment ရေးသူရဲ့ Name ကိုနှိပ်ရင် Profile Page သွားမယ်။
- Avatar ကိုနှိပ်ရင်လည်း Profile Page သွားမယ်။
- Profile Visibility ရဲ့ Access Rules ကို လိုက်နာမယ်။

## FR-COMMENT-036 — Private Profile Navigation
- Comment Author ရဲ့ Profile က Private ဖြစ်နေရင် အခြားသူတွေ Profile Page ကို ဝင်လို့မရဘူး။
- Owner ကိုယ်တိုင်တော့ ဝင်ကြည့်နိုင်မယ်။
- Followers Count နဲ့ Following Count ပြသမှုအတွက် အရင်သတ်မှတ်ထားတဲ့ Rule ကို ဆက်လက်လိုက်နာမယ်။

## R-COMMENT-037 — Private Profile Access Enforcement
- Comment Author ရဲ့ Profile Visibility ကို အရင်စစ်မယ်။
- Private ဖြစ်နေရင် Owner မှလွဲ၍ အခြားသူတွေ ဝင်ကြည့်လို့မရဘူး။
- Comment ကို Public Post မှာ ရေးထားတာဖြစ်စေ ဒီ Rule ကို မပြောင်းလဲဘူး။

## FR-COMMENT-038 — Reply Mention
- Reply ရေးတဲ့အခါ @username ကို အလိုအလျောက် ထည့်မပေးဘူး။
- User ကိုယ်တိုင် Username ရိုက်ထည့်မှသာ Mention ဖြစ်မယ်။

## FR-COMMENT-039 — User Mention
- Comment နဲ့ Reply ထဲမှာ @username နဲ့ အခြား User ကို Mention လုပ်နိုင်မယ်။
- Mention ခံရတဲ့ User ဆီ Notification ပို့မယ်။
- Mention ထဲက Username ကိုနှိပ်ရင် သက်ဆိုင်ရာ Profile Page ကို သွားမယ်။
- Profile Privacy Rules ကို လိုက်နာမယ်။

## FR-COMMENT-040 — Mention Suggestions
- User က @ ရိုက်လိုက်တာနဲ့ Username Suggestions ပြမယ်။
- ရိုက်ထည့်လာတဲ့စာသားနဲ့ ကိုက်ညီတဲ့ Users တွေကို Filter လုပ်ပြမယ်။
- User တစ်ယောက်ကို ရွေးလိုက်ရင် Mention ထည့်ပေးမယ်။

## FR-COMMENT-041 — Mention Limit
- Comment တစ်ခုမှာ User တစ်ယောက်ပဲ Mention လုပ်နိုင်မယ်။
- User အများကြီးကို တစ်ပြိုင်နက် Mention လုပ်လို့မရဘူး။
- Reply တစ်ခုချင်းစီမှာလည်း ဒီ Rule ကို အသုံးပြုမယ်။

## FR-COMMENT-041 — Mention Limit


FR-COMMENT-042 — Self Mention Restriction
- ကိုယ့်ကိုယ်ကို @username နဲ့ Mention လုပ်လို့မရဘူး။
- အခြား User တစ်ယောက်ကိုပဲ Mention လုပ်နိုင်မယ်။

## FR-COMMENT-043 — Mention Notification on Edit
- Comment ကို Edit လုပ်ပေမဲ့ ရှိပြီးသား Mention အတွက် Notification ထပ်မပို့ဘူး။
- Mention အသစ် ထည့်လိုက်မှသာ Notification ပို့မယ်။
- Mention အဟောင်းကို ဖယ်ရှားလိုက်ရင် Notification မပို့ဘူး။

## - Mention ခံထားရတဲ့ User က Account Delete လုပ်ရင် Comment ထဲက Mention ကို ဖယ်ရှားမယ်။
- @username ကို ဆက်မပြတော့ဘူး။
- ကျန်တဲ့ Comment Text ကို ဆက်လက်ပြသမယ်။

## FR-COMMENT-045 — Mention Private Profile Users
- Private Profile ပိုင်ရှင်ကိုလည်း Mention လုပ်နိုင်မယ်။
- Mention Notification ပို့မယ်။
- Mention လုပ်ထားတာကြောင့် Private Profile ရဲ့ Content ကို ဝင်ကြည့်ခွင့် မရစေရဘူး။
- Profile Privacy Rules ကို ဆက်လက်လိုက်နာမယ်။

## FR-COMMENT-046 — Mention Notification Privacy
- Private Profile ပိုင်ရှင်ကို Mention လုပ်ရင် Notification ပို့မယ်။
- Notification မှာ Mention လုပ်ထားတဲ့ Public Post / Comment ကို ပြမယ်။
- Private Profile ရဲ့ ကိုယ်ပိုင် Content တွေကိုတော့ ဖော်ပြခွင့်မရှိဘူး။
- Profile Privacy Rules ကို ဆက်လက်လိုက်နာမယ်။

## FR-COMMENT-047 — Mention Replacement
- User အဟောင်းရဲ့ Mention ကို ဖယ်ရှားမယ်။
- User အသစ်ကို Mention အဖြစ် သတ်မှတ်မယ်။
- User အသစ်ဆီ Notification ပို့မယ်။
- User အဟောင်းဆီ Notification အသစ် မပို့ဘူး။

## FR-COMMENT-048 — Mention Notification Navigation
- Mention Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post Page ကိုဖွင့်မယ်။
- Mention ပါတဲ့ Comment ကို တိုက်ရိုက် Highlight လုပ်ပြီး ပြမယ်။
- Nested Reply ဖြစ်ရင် သက်ဆိုင်ရာ Reply ကိုလည်း Highlight လုပ်မယ်။

## FR-COMMENT-049 — Duplicate Mention Prevention
- Comment တစ်ခုမှာ User တစ်ယောက်ကို တစ်ကြိမ်ပဲ Mention လုပ်နိုင်မယ်။
- တူညီတဲ့ @username ကို ထပ်ရေးထားရင် Duplicate Mention အဖြစ် သတ်မှတ်မယ်။
- Mention Notification ကိုလည်း တစ်ကြိမ်ပဲ ပို့မယ်။

## FR-COMMENT-050 — Mention After Account Deactivation
- Mention လုပ်ခံထားရတဲ့ User က Account Deactivate လုပ်ရင် Mention ကို ဖယ်ရှားမယ်။
- Comment ထဲက ကျန်တဲ့စာသားကို မဖျက်ဘဲ ထိန်းသိမ်းမယ်။
- Mention Notification အသစ် မပို့တော့ဘူး။

## FR-COMMENT-051 — Comment Reporting
- လက်ရှိ Version မှာ Report Comment Feature မပါဝင်ပါ။

## FR-COMMENT-052 — Pin Comment
- Post Owner က သူ့ Post အောက်က Comment ကို Pin / Unpin လုပ်နိုင်မယ်။
- Pin လုပ်ထားတဲ့ Comment ကို ပုံမှန် Comment တွေထက် အပေါ်မှာ ပြမယ်။

## FR-COMMENT-052 — Pin Comment
- Post Owner က သူ့ Post အောက်က Comment ကို Pin / Unpin လုပ်နိုင်မယ်။
- Pin လုပ်ထားတဲ့ Comment ကို ပုံမှန် Comment တွေထက် အပေါ်မှာ ပြမယ်။

## FR-COMMENT-052 — Pin Comment
- Post Owner က သူ့ Post အောက်က Comment ကို Pin / Unpin လုပ်နိုင်မယ်။
- Pin လုပ်ထားတဲ့ Comment ကို ပုံမှန် Comment တွေထက် အပေါ်မှာ ပြမယ်။

## FR-COMMENT-055 — Delete Pinned Comment
- Pinned Comment ကို Delete လုပ်နိုင်မယ်။
- Delete လုပ်တဲ့အခါ Pin Status ကို အလိုအလျောက် ဖယ်ရှားမယ်။
- နောက်ထပ် Comment ကို Pin လုပ်နိုင်မယ်။

## FR-COMMENT-056 — Pin Owner's Own Comment
- Post Owner က သူကိုယ်တိုင်ရေးထားတဲ့ Main Comment ကိုလည်း Pin လုပ်နိုင်မယ်။
- အခြား User ရေးထားတဲ့ Main Comment တွေကိုလည်း Pin လုပ်နိုင်မယ်။
- တစ်ချိန်မှာ Pin လုပ်ထားတဲ့ Comment တစ်ခုပဲ ရှိနိုင်မယ်။

## FR-COMMENT-057 — Edit Pinned Comment
- Owner က Pinned Comment ကို Edit လုပ်နိုင်မယ်။
- Edit လုပ်ပြီးနောက်လည်း Pin Status ကို ဆက်ထိန်းထားမယ်။
- Comment ကို အပေါ်ဆုံးမှာပဲ ပြသမယ်။

## FR-COMMENT-058 — Pinned Comment Indicator
- Pinned Comment မှာ Pinned Label သို့မဟုတ် Pin Icon ပြမယ်။
- အခြား Comment တွေထက် အပေါ်ဆုံးမှာ ပြမယ်။

## FR-COMMENT-059 — Pinned Comment Notification
- Post Owner က Comment တစ်ခုကို Pin လုပ်ရင် Comment Author ဆီ Notification ပို့မယ်။
- Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post ရဲ့ Comment ကို တိုက်ရိုက်သွားမယ်။
- ကိုယ်ပိုင် Comment ကို Pin လုပ်ရင် ကိုယ့်ဆီ Notification မပို့ဘူး။

## FR-COMMENT-060 — Unpin Notification
- Comment ကို Unpin လုပ်တဲ့အခါ Notification မပို့ပါ။
- Pin လုပ်တဲ့အချိန်မှာပဲ Notification ပို့မယ်။

## FR-COMMENT-061 — Pinned Comment Visibility
- Public Post ကို ကြည့်နိုင်သူအားလုံး Pinned Comment ကို မြင်နိုင်မယ်။
- Guest Users လည်း မြင်နိုင်မယ်။
- Private Post ရဲ့ Visibility Rules ကိုတော့ ဆက်လက်လိုက်နာမယ်။

## FR-COMMENT-062 — Comment Pin Permission
- Post Owner တစ်ယောက်တည်းသာ သူ့ Post ရဲ့ Main Comment ကို Pin / Unpin လုပ်နိုင်မယ်။
- Followers နဲ့ အခြား Users တွေမှာ Pin Permission မရှိပါ။

## FR-COMMENT-063 — Pinned Comment After Owner Deactivation
- Post Owner Account Deactivate ဖြစ်ရင် သူ့ Post တွေရဲ့ Pin Status ကို အလိုအလျောက် ဖယ်ရှားမယ်။
- Comment တွေကိုတော့ မဖျက်ဘဲ ဆက်ထားမယ်။

## FR-COMMENT-064 — Comments After Post Deletion
- Post ကို Delete လုပ်တဲ့အခါ Main Comments အားလုံးကို Permanent Delete လုပ်မယ်။
- Nested Replies အားလုံးကိုပါ Permanent Delete လုပ်မယ်။
- Comment Likes တွေကိုလည်း Permanent Delete လုပ်မယ်။
- Post ကို 7 ရက်အတွင်း Restore လုပ်ခဲ့ရင်တောင် Comments တွေကို ပြန်မရနိုင်ပါ။

## FR-COMMENT-065 — Pinned Comment After Post Restoration
- Post ကို 7 ရက်အတွင်း Restore လုပ်ရင် Pinned Comment မရှိတော့ပါ။
- Comment တွေကိုလည်း ပြန်မရနိုင်ပါ။
- Post Owner က Comment အသစ်ရရှိလာတဲ့အခါ ပြန် Pin လုပ်နိုင်မယ်။

## FR-COMMENT-066 — Pinned Comment Sorting
- Pinned Comment ကို မူလ Created Date အတိုင်းပဲ ပြသမယ်။
- Main Comments တွေကို Oldest First အတိုင်း ဆက်ပြမယ်။
- Pinned Comment မှာ Pinned Label / Icon ကိုတော့ ပြသမယ်။

## FR-COMMENT-067 — New Comment Notification
- User တစ်ယောက်က ကိုယ့် Post မှာ Main Comment ရေးရင် Post Owner ဆီ Notification ပို့မယ်။
- ကိုယ့် Post မှာ ကိုယ်တိုင် Comment ရေးရင် ကိုယ့်ဆီ Notification မပို့ဘူး။
- Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post ရဲ့ Comment ကို တိုက်ရိုက်သွားမယ်။

## FR-COMMENT-068 — Multiple Comment Notifications
- Comment တစ်ခုစီအတွက် Notification အသစ်တစ်ခု ဖန်တီးမယ်။
- တူညီတဲ့ User က Post တစ်ခုတည်းမှာ Comment အများကြီးရေးရင်လည်း Notification တစ်ခုစီ ပို့မယ်။
- Notification တွေကို ပေါင်းစည်းခြင်း (Grouping) မလုပ်ပါ။

## FR-COMMENT-069 — Comment Notification Navigation
- Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post Page ကိုဖွင့်မယ်။
- သက်ဆိုင်ရာ Comment ကို တိုက်ရိုက် Highlight လုပ်မယ်။
- Nested Reply ဖြစ်ရင် သက်ဆိုင်ရာ Reply ကို Highlight လုပ်မယ်။

## FR-COMMENT-070 — Notification After Comment Deletion
- Comment ကို Delete လုပ်ပေမဲ့ ရှိပြီးသား Notification ကို ဆက်ထားမယ်။
- Notification ကိုနှိပ်ရင် This comment has been deleted. လို့ပြမယ်။
- မူရင်း Comment Content ကို Notification မှာ ဆက်မပြတော့ပါ။

## FR-COMMENT-071 — Self-Comment Notification
- Post Owner ကိုယ်တိုင် သူ့ Post မှာ Comment ရေးရင် Notification မပို့ပါ။
- အခြား User ရဲ့ Comment အသစ်အတွက်သာ Post Owner ကို Notification ပို့မယ်။

## FR-COMMENT-072 — Comment Notification Recipients
- Comment အသစ်အတွက် Post Owner တစ်ယောက်တည်းကို Notification ပို့မယ်။
- Post Owner ရဲ့ Followers တွေဆီ Notification မပို့ပါ။

## FR-COMMENT-073 — Comment Notification Content
- Notification မှာ Comment ရေးသူရဲ့ @username ကို ပြမယ်။
- Comment Content ရဲ့ စာသားအတိုကိုပါ Preview အဖြစ် ပြမယ်။
- ဥပမာ — @zaw_shein: "This is a great project!"

## FR-COMMENT-074 — Comment Notification Preview Length
- Notification ထဲမှာ Comment Content ကို အများဆုံး 50 Characters ပြမယ်။
- 50 Characters ကျော်ရင် ... နဲ့ ဖြတ်ပြမယ်။

## FR-COMMENT-075 — Auto Mark Notification as Read
- User က Comment Notification ကို နှိပ်လိုက်တာနဲ့ Read အဖြစ် အလိုအလျောက် ပြောင်းမယ်။
- Unread Notification Count ကို ချက်ချင်း Update လုပ်မယ်။

## - User က Notification တစ်ခုချင်းစီကို Delete လုပ်နိုင်မယ်။
- Delete လုပ်လိုက်တဲ့ Notification ကို ပြန်ယူလို့မရပါ။
- မူရင်း Comment ကိုတော့ မထိခိုက်စေပါ။

## FR-COMMENT-077 — Clear All Notifications
- Clear All Feature မပါဝင်ပါ။
- User က Notification တစ်ခုချင်းစီကိုသာ Delete လုပ်နိုင်မယ်။

## FR-COMMENT-078 — Notification Pagination
- ပထမဆုံး Notification 10 ခု ပြမယ်။
- Scroll လုပ်ပြီး အောက်ဆုံးနားရောက်ရင် နောက်ထပ် 10 ခု Auto Load လုပ်မယ်။
- Notification အားလုံးကုန်သွားရင် ထပ်မ Load လုပ်တော့ပါ။

## FR-COMMENT-079 — Notification Sorting
- Notification အသစ်ဆုံးကို အပေါ်ဆုံးမှာ ပြမယ်။
- created_at DESC အတိုင်း Sorting လုပ်မယ်။

## - User A က User B ကို Follow လုပ်ရင် User B ဆီ Notification ပို့မယ်။
- User A ကိုယ်တိုင် Follow လုပ်တာဖြစ်လို့ Self Notification မပို့ပါ။
- Unfollow လုပ်တဲ့အခါ Notification မပို့ပါ။

## FR-NOTIFICATION-002 — Follow Back Notification
- User B က User A ကို Follow Back လုပ်ရင် User A ဆီ Notification အသစ် ပို့မယ်။
- Follow Back ကိုလည်း ပုံမှန် Follow Event အဖြစ် သတ်မှတ်မယ်။
- Self Notification မပို့ပါ။

## FR-NOTIFICATION-003 — Follow Notification Navigation
- Follow Notification ကိုနှိပ်ရင် Follow လုပ်လာတဲ့ User ရဲ့ Profile Page ကို တိုက်ရိုက်သွားမယ်။
- Profile က Private ဖြစ်နေရင် သတ်မှတ်ထားတဲ့ Profile Privacy Rules ကို လိုက်နာမယ်။

## FR-NOTIFICATION-004 — Follow Notification Content
- Follow လုပ်လာတဲ့ User ရဲ့ @username ကို ပြမယ်။
- Notification Text: @username started following you.

## FR-NOTIFICATION-005 — Follow Notification History
- Follow လုပ်တိုင်း Notification အသစ် ဖန်တီးမယ်။
- Follow → Unfollow → Follow ပြန်လုပ်ရင် Notification အသစ် ထပ်ရမယ်။
- အရင် Notification ကို Update မလုပ်ပါ။

## FR-NOTIFICATION-006 — Unfollow Notification
- User တစ်ယောက်က Unfollow လုပ်ရင် Notification မပို့ပါ။
- Follow လုပ်တဲ့အချိန်မှာပဲ Notification ပို့မယ်။

## FR-NOTIFICATION-007 — Follow Notification Avatar
- Follow Notification မှာ User ရဲ့ Profile Avatar ကို ပြမယ်။
- Avatar နဲ့ Username ကို ပြမယ်။
- Avatar ကိုနှိပ်ရင် သက်ဆိုင်ရာ User ရဲ့ Profile Page ကို သွားမယ်။

## FR-NOTIFICATION-008 — Follow Notification Avatar Update
- Notification အဟောင်းတွေမှာလည်း User ရဲ့ လက်ရှိ Profile Avatar ကို ပြမယ်။
- Avatar ကို Snapshot အနေနဲ့ သိမ်းထားမှာမဟုတ်ဘဲ User Profile Relationship ကနေ ယူမယ်။

## FR-NOTIFICATION-009 — Delete Follow Notification
- လက်ခံရရှိသူက Follow Notification တစ်ခုချင်းစီကို Delete လုပ်နိုင်မယ်။
- Delete လုပ်ပြီးရင် ပြန်ယူလို့မရပါ။
- မူရင်း Follow Relationship ကိုတော့ မထိခိုက်စေပါ။

## FR-NOTIFICATION-010 — Like Notification Content
- Like လုပ်သူရဲ့ @username ကို ပြမယ်။
- Like လုပ်ခံရတဲ့ Post ရဲ့ စာသားအတိုကို Preview အဖြစ် ပြမယ်။
- ဥပမာ — @zaw_shein: "This is my new Laravel project..."

## FR-NOTIFICATION-011 — Like Notification Preview Length
- Like Notification မှာ Post Content ကို အများဆုံး 50 Characters ပြမယ်။
- 50 Characters ကျော်ရင် ... နဲ့ ဖြတ်ပြမယ်။

## FR-NOTIFICATION-012 — Like Notification Navigation
- Like Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post Page ကို ဖွင့်မယ်။
- သက်ဆိုင်ရာ Post ကို Highlight လုပ်မယ်။

## FR-NOTIFICATION-013 — Like Notification History
- ပထမဆုံး Like လုပ်ရင် Notification ဖန်တီးမယ်။
- Unlike လုပ်ပြီး ပြန် Like လုပ်ရင် Notification အသစ် မဖန်တီးဘဲ အရင် Notification ကို Update လုပ်မယ်။
- Post Like Notification အတွက်သာ ဒီ Rule ကို သုံးမယ်။ Comment Like Notification Rule နဲ့ မတူပါ။

## FR-NOTIFICATION-014 — Notification After Unlike
- Unlike လုပ်တဲ့အခါ ရှိပြီးသား Notification ကို ဆက်ထားမယ်။
- Unlike အတွက် Notification အသစ် မပို့ပါ။
- နောက်တစ်ကြိမ် Like လုပ်ရင် ရှိပြီးသား Notification ကို Update လုပ်မယ်။

## FR-NOTIFICATION-015 — Like Notification Avatar
- Like လုပ်သူရဲ့ Profile Avatar ကို ပြမယ်။
- Username နဲ့ Post Content Preview (50 Characters) ကိုပါ ပြမယ်။
- Avatar ကိုနှိပ်ရင် Like လုပ်သူရဲ့ Profile Page ကို သွားမယ်။

## FR-NOTIFICATION-016 — Like Notification Avatar Update
- Notification အဟောင်းတွေမှာလည်း Like လုပ်သူရဲ့ လက်ရှိ Profile Avatar ကို ပြမယ်။
- User Profile Relationship ကနေ Avatar ကို ရယူမယ်။ Snapshot မသိမ်းပါ။

## FR-NOTIFICATION-016 — Like Notification Avatar Update
- Notification အဟောင်းတွေမှာလည်း Like လုပ်သူရဲ့ လက်ရှိ Profile Avatar ကို ပြမယ်။
- User Profile Relationship ကနေ Avatar ကို ရယူမယ်။ Snapshot မသိမ်းပါ။

## FR-NOTIFICATION-017 — Self-Like Notification
- Post Owner က သူ့ Post ကို Like လုပ်နိုင်မယ်။
- Like Count တိုးမယ်။
- ကိုယ့်ဆီ Notification မပို့ပါ။

## FR-NOTIFICATION-018 — Delete Like Notification
- User က Like Notification ကို ကိုယ်တိုင် Delete လုပ်လို့မရပါ။
- Follow နဲ့ Comment Notification တွေရဲ့ Delete Permission နဲ့ မတူပါ။

## FR-NOTIFICATION-019 — Notification Deletion Permissions
- Follow Notification — Delete လုပ်နိုင်မယ်။
- Comment Notification — Delete လုပ်နိုင်မယ်။
- Like Notification — Delete လုပ်လို့မရပါ။

## FR-NOTIFICATION-019 — Notification Deletion Permissions
- Follow Notification — Delete လုပ်နိုင်မယ်။
- Comment Notification — Delete လုပ်နိုင်မယ်။
- Like Notification — Delete လုပ်လို့မရပါ။

## FR-NOTIFICATION-021 — Reply Notification Preview Length
- Reply Content ကို အများဆုံး 50 Characters ပြမယ်။
- 50 Characters ကျော်ရင် ... နဲ့ ဖြတ်ပြမယ်။

## FR-NOTIFICATION-022 — Reply Notification Navigation
- Notification ကိုနှိပ်ရင် သက်ဆိုင်ရာ Post Page ကိုဖွင့်မယ်။
- Reply ကို တိုက်ရိုက် Highlight လုပ်မယ်။
- Nested Reply ဖြစ်ရင် သက်ဆိုင်ရာ Reply ကို Highlight လုပ်မယ်။

## FR-NOTIFICATION-023 — Reply Notification Grouping
- တူညီတဲ့ User က တူညီတဲ့ Comment ကို Reply အကြိမ်များစွာ ရေးရင် Notification တစ်ခုတည်းကို Update လုပ်မယ်။
- Reply အသစ်ရောက်တိုင်း Notification Content ကို နောက်ဆုံး Reply Content နဲ့ Update လုပ်မယ်။

## FR-NOTIFICATION-024 — Reply Notification Grouping Scope
- User တစ်ယောက်က Post တစ်ခုတည်းအောက်မှာ Reply အကြိမ်များစွာ ရေးရင် Notification ကို စုစည်းမယ်။
- Comment မတူပေမဲ့ Post တစ်ခုတည်းအောက်က Reply တွေဖြစ်ရင် Group လုပ်နိုင်မယ်။
- Reply အသစ်ရောက်တိုင်း Notification Content ကို နောက်ဆုံး Reply Content နဲ့ Update လုပ်မယ်။
- Notification လက်ခံသူ မတူရင် သီးခြား Notification ထားမယ်။

## FR-NOTIFICATION-025 — Grouped Reply Notification Display
- Group လုပ်ထားတဲ့ Reply အရေအတွက်ကို ပြမယ်။
- နောက်ဆုံး Reply Content ကို Preview ပြမယ်။
- ဥပမာ — @username sent 3 replies: "Latest reply..."
- Preview ကို အများဆုံး 50 Characters ပြမယ်။

## FR-NOTIFICATION-026 — Delete Reply Notification
- User က Reply Notification ကို ကိုယ်တိုင် Delete လုပ်လို့မရပါ။
- Reply Notification ကို Group လုပ်ထားတဲ့အခါလည်း ဒီ Rule အတိုင်းပဲ ဖြစ်မယ်။

## FR-NOTIFICATION-027 — Separate Comment and Reply Notifications
- Main Comment ရေးလျှင် Comment Notification သီးခြားပို့မယ်။
- Reply ရေးလျှင် Reply Notification သီးခြားပို့မယ်။
- နှစ်ခုကို Notification တစ်ခုတည်းအဖြစ် ပေါင်းစည်းမည်မဟုတ်ပါ။

## FR-NOTIFICATION-028 — Auto Mark Reply Notification as Read
- User က Reply Notification ကို Click လုပ်လိုက်တာနဲ့ Automatically Read ဖြစ်မယ်။
- Unread Count ကိုလည်း ချက်ချင်း Update လုပ်မယ်။

## FR-NOTIFICATION-029 — Reply Notification Preview Length
- Reply Content ကို အများဆုံး 50 characters ပြမယ်။
- 50 characters ကျော်ရင် ... နဲ့ ဖြတ်ပြမယ်။
- Grouped Reply Notification မှာလည်း Latest Reply Preview ကို ဒီ Rule အတိုင်းပြမယ်။

## FR-NOTIFICATION-030 — Mention Notification History
- Mention တစ်ခုစီအတွက် Notification အသစ်တစ်ခု ဖန်တီးမယ်။
- User တစ်ယောက်တည်းက Mention အကြိမ်ကြိမ်လုပ်ရင်လည်း Notification အသစ်တွေ သီးခြားရရှိမယ်။
- Notification တွေကို Group လုပ်မှာမဟုတ်ပါ။

## FR-NOTIFICATION-031 — Mention Notification Content

ဥပမာ -

@username mentioned you in a comment: "I am learning Laravel..."
- Mention လုပ်သူရဲ့ Username ပြမယ်။
- Mention ပါဝင်တဲ့ Comment / Reply Content Preview ပြမယ်။

## FR-NOTIFICATION-032 — Mention Notification Preview Length
- Comment / Reply Content ကို အများဆုံး 50 characters ပြမယ်။
- ကျော်သွားရင် ... နဲ့ ဖြတ်ပြမယ်။

## FR-NOTIFICATION-033 — Mention Notification Navigation
- Notification ကို Click လုပ်ရင် သက်ဆိုင်ရာ Post Page ကို သွားမယ်။
- Mention ပါတဲ့ Comment ကို တိုက်ရိုက် Highlight လုပ်မယ်။
- Nested Reply မှာ Mention ဖြစ်ရင် အဲဒီ Reply ကို တိုက်ရိုက် Highlight လုပ်မယ်။

## FR-NOTIFICATION-034 — Mention Notification Avatar
- Notification မှာ Mention ခံရသူရဲ့ Avatar ကို ပြမယ်။
- ဒီနေရာမှာ Mention ခံရသူက Notification လက်ခံရရှိတဲ့ User ဖြစ်တယ်။

## FR-NOTIFICATION-035 — Mention Notification Username
- Avatar: Mention ခံရသူရဲ့ Avatar။
- Username: Mention လုပ်သူရဲ့ Username။
- Content: Mention ပါတဲ့ Comment / Reply Preview (အများဆုံး 50 characters)။

## FR-NOTIFICATION-036 — Mention Notification Avatar Update
- Notification ထဲမှာ Mention ခံရသူရဲ့ လက်ရှိ Profile Avatar ကို အမြဲပြမယ်။
- Avatar ကို Snapshot အနေနဲ့ သိမ်းထားမှာမဟုတ်ဘဲ User Profile Relationship ကနေ ရယူမယ်။

## FR-NOTIFICATION-037 — Self Mention Restriction
- User က ကိုယ့်ကိုယ်ကို @username Mention လုပ်လို့မရပါ။
- Self Mention အတွက် Notification မပို့ပါ။

## FR-NOTIFICATION-038 — Delete Mention Notification
- User က Mention Notification ကို ကိုယ်တိုင် Delete လုပ်လို့မရပါ။
- Notification History ထဲမှာ ဆက်လက်ရှိနေမယ်။

## FR-NOTIFICATION-038 — Delete Mention Notification
- User က Mention Notification ကို ကိုယ်တိုင် Delete လုပ်လို့မရပါ။
- Notification History ထဲမှာ ဆက်လက်ရှိနေမယ်။

## FR-NOTIFICATION-040 — Pin Comment Notification Content

ဥပမာ -

@username pinned your comment: "I am learning Laravel..."
- Pin လုပ်သူရဲ့ Username ပြမယ်။
- ကိုယ့် Comment ရဲ့ Content Preview ပြမယ်။

## FR-NOTIFICATION-041 — Pin Comment Notification Preview Length
- Comment Content ကို အများဆုံး 50 characters ပြမယ်။
- ကျော်သွားရင် ... နဲ့ ဖြတ်ပြမယ်။

## FR-NOTIFICATION-042 — Pin Comment Notification Navigation
- Notification ကို Click လုပ်ရင် သက်ဆိုင်ရာ Post Page ကို သွားမယ်။
- Pinned Comment ကို တိုက်ရိုက် Highlight လုပ်ပြမယ်။

##  FR-NOTIFICATION-043 — Pin Comment Notification Avatar
- Notification မှာ Comment ပိုင်ရှင်ရဲ့ Avatar ကို ပြမယ်။
- Avatar က လက်ရှိ Profile Avatar ဖြစ်ရမယ်။

## FR-NOTIFICATION-044 — Pin Comment Notification Username
- Avatar: Comment ပိုင်ရှင်ရဲ့ လက်ရှိ Avatar။
- Username: Comment ပိုင်ရှင်ရဲ့ Username။
- Content: Comment Content Preview (အများဆုံး 50 characters)။

## FR-NOTIFICATION-045 — Pin Comment Notification Avatar Update
- Notification မှာ Comment ပိုင်ရှင်ရဲ့ လက်ရှိ Avatar ကို အမြဲပြမယ်။
- User Profile Relationship ကနေ ရယူမယ်။ Snapshot အနေနဲ့ သိမ်းထားမှာမဟုတ်ပါ။

## FR-NOTIFICATION-046 — Pin Comment Notification History
- ပထမအကြိမ် Pin လုပ်ရင် Notification အသစ်ဖန်တီးမယ်။
- Unpin လုပ်ရင် Notification မပို့ဘူး။
- ပြန် Pin လုပ်ရင် အရင် Notification ကို Update လုပ်မယ်။
- Notification အသစ် ထပ်မဖန်တီးဘူး။

## FR-NOTIFICATION-047 — Pin Notification After Unpin
- Unpin လုပ်တဲ့အခါ အရင် Pin Notification ကို ဆက်ထားမယ်။
- Notification ကို အလိုအလျောက် Delete မလုပ်ဘူး။
- နောက်တစ်ကြိမ် ပြန် Pin လုပ်ရင် အရင် Notification ကို Update လုပ်မယ်။

## FR-NOTIFICATION-048 — Unread Notification Count Display
- Unread Count ကို 99 အထိ အတိအကျပြမယ်။
- 99 ထက်များရင် 99+ လို့ပြမယ်။
- ဥပမာ 5, 25, 99, 99+။

## FR-NOTIFICATION-048 — Unread Notification Count Display
- Unread Count ကို 99 အထိ အတိအကျပြမယ်။
- 99 ထက်များရင် 99+ လို့ပြမယ်။
- ဥပမာ 5, 25, 99, 99+။

## FR-NOTIFICATION-050 — Real-time Notification
- Browser Refresh မလုပ်ဘဲ Notification အသစ်ကို ချက်ချင်းပြမယ်။
- Unread Count ကိုလည်း Real-time Update လုပ်မယ်။
- Technical Implementation အတွက် Laravel Reverb / WebSocket ကို အသုံးပြုနိုင်တယ်။

## FR-NOTIFICATION-051 — Notification Toast
- Notification အသစ်ရောက်လာတဲ့အခါ Popup Toast မပြဘူး။
- Notification Bell နဲ့ Unread Count ကိုပဲ Real-time Update လုပ်မယ်။

## FR-NOTIFICATION-052 — Notification Bell Indicator
- Notification Bell ဘေးမှာ Unread Count ပြမယ်။
- 99 အထိ အတိအကျပြမယ်။
- 99 ကျော်ရင် 99+ ပြမယ်။
- Count ကို Real-time Update လုပ်မယ်။

## FR-NOTIFICATION-053 — Notification Dropdown
- Notification Bell ကို Click လုပ်ရင် Dropdown Panel ပေါ်မယ်။
- နောက်ဆုံး Notification 5 ခု ပြမယ်။
- See All ကို Click လုပ်ရင် Notification Page ကို သွားမယ်။

## FR-NOTIFICATION-054 — Dropdown Notification Sorting
- Notification အသစ်ဆုံးကို အပေါ်ဆုံးမှာ ပြမယ်။
- Sorting: created_at DESC
- Read / Unread Status က Sorting ကို မပြောင်းလဲစေဘူး။

## FR-NOTIFICATION-054 — Dropdown Notification Sorting
- Notification အသစ်ဆုံးကို အပေါ်ဆုံးမှာ ပြမယ်။
- Sorting: created_at DESC
- Read / Unread Status က Sorting ကို မပြောင်းလဲစေဘူး။

## FR-NOTIFICATION-056 — Notification Dropdown Empty State
- Notification မရှိသေးရင် Empty State Illustration ပြမယ်။
- No notifications yet. ဆိုတဲ့စာသားလည်း ပြမယ်။

## FR-NOTIFICATION-056 — Notification Dropdown Empty State
- Notification မရှိသေးရင် Empty State Illustration ပြမယ်။
- No notifications yet. ဆိုတဲ့စာသားလည်း ပြမယ်။

## FR-NOTIFICATION-057 — Notification Dropdown Close Behavior
- Dropdown ဖွင့်ထားစဉ် အပြင်ဘက်ကို Click လုပ်ရင် အလိုအလျောက် ပိတ်မယ်။
- Bell ကို ထပ် Click လုပ်ရင်လည်း ပိတ်မယ်။

## FR-NOTIFICATION-057 — Notification Dropdown Close Behavior
- Dropdown ဖွင့်ထားစဉ် အပြင်ဘက်ကို Click လုပ်ရင် အလိုအလျောက် ပိတ်မယ်။
- Bell ကို ထပ် Click လုပ်ရင်လည်း ပိတ်မယ်။

## FR-NOTIFICATION-057 — Notification Dropdown Close Behavior
- Dropdown ဖွင့်ထားစဉ် အပြင်ဘက်ကို Click လုပ်ရင် အလိုအလျောက် ပိတ်မယ်။
- Bell ကို ထပ် Click လုပ်ရင်လည်း ပိတ်မယ်။

## FR-NOTIFICATION-057 — Notification Dropdown Close Behavior
- Dropdown ဖွင့်ထားစဉ် အပြင်ဘက်ကို Click လုပ်ရင် အလိုအလျောက် ပိတ်မယ်။
- Bell ကို ထပ် Click လုပ်ရင်လည်း ပိတ်မယ်။

## FR-NOTIFICATION-061 — Notification Item UI

Notification တစ်ခုချင်းစီမှာ အောက်ပါတို့ ပါမယ်။
- User Avatar
- Notification Text
- Time
- Read / Unread Indicator

## FR-NOTIFICATION-062 — Unread Notification Styling
- Unread Notification ကို Light Background Color နဲ့ Highlight လုပ်မယ်။
- Read Notification ကို ပုံမှန် Background အတိုင်း ပြမယ်။
- Notification ကို Click လုပ်ပြီး Read ဖြစ်သွားရင် Highlight ပျောက်မယ်။

## FR-NOTIFICATION-063 — Notification Time Format
- 2 minutes ago
- 1 hour ago
- Yesterday
- 3 days ago

## FR-NOTIFICATION-064 — Notification Page Pagination
- ပထမဆုံး Notification 10 ခု Load လုပ်မယ်။
- Page အောက်ဆုံးနားရောက်တာနဲ့ နောက်ထပ် 10 ခု အလိုအလျောက် Load လုပ်မယ်။
- Notification အသစ်တွေကို Newest First အတိုင်း ပြမယ်။

## FR-NOTIFICATION-064 — Notification Page Pagination
- ပထမဆုံး Notification 10 ခု Load လုပ်မယ်။
- Page အောက်ဆုံးနားရောက်တာနဲ့ နောက်ထပ် 10 ခု အလိုအလျောက် Load လုပ်မယ်။
- Notification အသစ်တွေကို Newest First အတိုင်း ပြမယ်။

## FR-NOTIFICATION-066 — Notification Page End State

- Notification အားလုံး Load ပြီးသွားရင် You've reached the end. ဆိုတဲ့စာသားပြမယ်။

## FR-NOTIFICATION-067 — Notification Page Empty State
- Notification မရှိသေးရင် No notifications yet. ဆိုတဲ့စာသားပဲ ပြမယ်။
- Illustration မထည့်ပါ။

## FR-NOTIFICATION-068 — Notification Delete Button UI
- Delete လုပ်ခွင့်ရှိတဲ့ Notification တွေမှာ Hover လုပ်တဲ့အခါမှ Delete Icon ပေါ်မယ်။
- Delete ခွင့်မရှိတဲ့ Notification တွေမှာ Delete Icon မပြပါ။
- Mobile မှာ Hover မရှိတဲ့အတွက် ဒီ UI ကို ဘယ်လိုပြမလဲဆိုတာ နောက်ပိုင်း သီးခြားသတ်မှတ်နိုင်တယ်။

## FR-NOTIFICATION-069 — Notification Delete Confirmation

Delete Icon ကို Click လုပ်တဲ့အခါ Confirmation Dialog ပြမယ်။

Are you sure you want to delete this notification?
- Confirm လုပ်မှ Delete ဖြစ်မယ်။
- Cancel လုပ်ရင် Notification ကို ဆက်ထားမယ်။

## FR-NOTIFICATION-070 — Notification Delete Animation
- Delete အောင်မြင်ပြီးရင် Notification ကို Fade Out Animation နဲ့ ဖယ်ရှားမယ်။
- Notification List ကို ချက်ချင်း Update လုပ်မယ်။

## FR-NOTIFICATION-071 — Notification Delete Failure
- Delete လုပ်ရာမှာ Server Error ဖြစ်ရင် Error Message ပြမယ်။
- ပြီးရင် Page ကို အလိုအလျောက် Refresh လုပ်မယ်။
- Server မှာ Delete မအောင်မြင်ခဲ့ရင် Notification ကို ပြန်လည်မြင်ရမယ်။

## FR-NOTIFICATION-072 — Mark All as Read
- Notification Page မှာ Mark All as Read Button ပါမယ်။
- Click လုပ်ရင် Unread Notification အားလုံး Read ဖြစ်မယ်။
- Unread Count ကို 0 အဖြစ် ချက်ချင်း Update လုပ်မယ်။
- Real-time UI ကိုလည်း Update လုပ်မယ်။

## FR-NOTIFICATION-073 — Mark All as Read Confirmation
- Mark All as Read ကို Click လုပ်ရင် Confirmation Dialog ပြမယ်။
- Confirm လုပ်မှ Unread Notification အားလုံး Read ဖြစ်မယ်။
- Cancel လုပ်ရင် မူလအတိုင်း ဆက်ထားမယ်။

## FR-NOTIFICATION-074 — Mark All as Read Dialog Message

Confirmation Dialog မှာ ဒီစာသားကို ပြမယ်။

Mark all notifications as read?

## FR-NOTIFICATION-075 — Mark All as Read Button Position

- Mark All as Read Button ကို Notification Page Header ရဲ့ ညာဘက်အပေါ်ထောင့်မှာ ထားမယ်။

## FR-NOTIFICATION-076 — Mark All as Read Loading State
- Server က လုပ်ဆောင်နေချိန် Button ထဲမှာ Loading Spinner ပြမယ်။
- Request ပြီးဆုံးတဲ့အထိ ထပ်နှိပ်လို့မရအောင် Disable လုပ်မယ်။

## FR-NOTIFICATION-077 — Mark All as Read Success Feedback
- Success Toast မပြပါ။
- Notification List ကို Update လုပ်မယ်။
- Unread Count ကို 0 ပြမယ်။
- Unread Background Highlight တွေ ပျောက်သွားမယ်။

## FR-NOTIFICATION-078 — Mark All as Read Failure
- Server Error ဖြစ်ရင် Error Message ပြမယ်။
- Notification တွေရဲ့ မူလ Read / Unread Status ကို ဆက်ထိန်းထားမယ်။
- Page ကို အလိုအလျောက် Refresh မလုပ်ပါ။


