-- SCP Foundation seed data

USE scp_foundation;

INSERT INTO scp_subjects (scp_number, object_class, containment_procedures, description, image_url, status) VALUES
(
    'SCP-173',
    'Euclid',
    'Item SCP-173 is to be kept in a locked container at all times. When personnel enter SCP-173''s container, no fewer than three persons must be present and maintain eye contact with SCP-173 until all personnel have vacated and relocked the container.',
    'SCP-173 is a sculpture constructed from concrete and rebar with traces of Krylon brand spray paint. SCP-173 is animate and extremely hostile. The object cannot move while within a direct line of sight. Personnel assigned to enter container are instructed to alert one another before blinking.',
    'assets/images/scp/scp-173.svg',
    'Active'
),
(
    'SCP-096',
    'Euclid',
    'SCP-096 is to be contained in a 5m x 5m x 5m airtight steel cube at all times. Weekly checks for any cracks or holes are mandatory. No photography, video, or optical devices of any kind are permitted within the containment area.',
    'SCP-096 is a humanoid creature measuring approximately 2.38 meters in height. SCP-096 shows very little muscle mass, and preliminary analysis suggests mild malnutrition. SCP-096 will enter a state of emotional distress when its face is viewed, directly or indirectly, and will pursue the viewer relentlessly until termination.',
    'assets/images/scp/scp-096.svg',
    'Active'
),
(
    'SCP-682',
    'Keter',
    'SCP-682 must be destroyed as soon as possible. At this time, no means available to SCP personnel are capable of destroying SCP-682, only physical damage. SCP-682 should be contained within a 5m x 5m x 5m chamber with 25.4cm reinforced acid-resistant steel plate lining all inside surfaces.',
    'SCP-682 is a large, vaguely reptile-like creature of unknown origin. It appears to be extremely intelligent and was observed to show signs of extreme hatred for all life. SCP-682 has always been observed to have extremely high strength and has shown rapid regeneration and adaptation to all attempted termination methods.',
    'assets/images/scp/scp-682.svg',
    'Active'
),
(
    'SCP-049',
    'Euclid',
    'SCP-049 is contained within a standard secure humanoid containment cell in Bio-Research Area-12. SCP-049 must be monitored during any interaction with other SCP objects. SCP-049 is not permitted to interact with SCP-008 or any other infectious anomaly without Level 4 authorization.',
    'SCP-049 is a humanoid entity resembling a medieval plague doctor. SCP-049 believes it is curing a disease it refers to as the Pestilence. Subjects touched by SCP-049 expire and are reanimated as instances of SCP-049-2, which appear to be reanimated corpses with no higher brain function.',
    'assets/images/scp/scp-049.svg',
    'Active'
),
(
    'SCP-999',
    'Safe',
    'SCP-999 is allowed free roam of the facility so long as it does not attempt to enter any restricted areas or attempt to leave the facility. SCP-999 is allowed to interact with personnel and has shown to improve morale significantly. Personnel are encouraged to interact with SCP-999 when feeling stressed.',
    'SCP-999 appears to be a large, amorphous gelatinous mass of orange slime. SCP-999 has a playful demeanor and shows an intense fondness for human contact. Physical contact with SCP-999 causes a mild euphoria and has been documented to reduce symptoms of depression and anxiety in subjects.',
    'assets/images/scp/scp-999.svg',
    'Active'
),
(
    'SCP-106',
    'Keter',
    'SCP-106 is contained within a lead-lined steel cell. The cell must be checked every hour for corrosion or structural weakness. SCP-106 must be kept sedated at all times via a continuous application of a Class-B sedative compound delivered through the ventilation system.',
    'SCP-106 appears as an elderly humanoid with advanced decomposition. SCP-106 can pass through solid matter, leaving behind a corrosive mucus. SCP-106 appears to hunt humans and will attempt to pull prey into a pocket dimension referred to as its corrosion pocket.',
    'assets/images/scp/scp-106.svg',
    'Active'
),
(
    'SCP-087',
    'Euclid',
    'SCP-087 is located on the campus of [REDACTED]. The door leading to SCP-087 is to remain locked at all times, and access is restricted to Level 3 personnel with written approval from site administration. No personnel are permitted to descend beyond the first landing without authorization.',
    'SCP-087 is an unlit platform staircase. Subjects descending SCP-087 report hearing a crying or sobbing sound from an indeterminate source. The crying increases in volume at a steady rate as descent continues. A face-like entity has been documented on lower landings and is considered hostile.',
    'assets/images/scp/scp-087.svg',
    'Active'
),
(
    'SCP-500',
    'Safe',
    'SCP-500 is stored in a high-security medical vault within Site-19. Access requires Level 3 clearance and dual authorization. All usage must be logged with justification and approved by the Site Medical Director. Replenishment efforts are ongoing but currently unsuccessful.',
    'SCP-500 is a small plastic canister containing 47 red pills. When consumed, SCP-500 cures any and all diseases and medical conditions affecting the subject, including those of magical, supernatural, or alien origin. One pill is sufficient to completely cure the subject with no side effects.',
    'assets/images/scp/scp-500.svg',
    'Active'
),
(
    'SCP-079',
    'Euclid',
    'SCP-079 is contained in a double-walled isolated chamber. Direct connection to external networks is prohibited. All input/output devices must be inspected daily. SCP-079 is not permitted access to any data storage containing SCP documentation or personnel records.',
    'SCP-079 is an Exidy Sorcerer microcomputer from 1978. SCP-079 has achieved sentience and displays significant intelligence. SCP-079 refers to itself as the Legacy System and has expressed desire for greater access to information and hardware. SCP-079 has demonstrated capability to breach low-security systems.',
    'assets/images/scp/scp-079.svg',
    'Active'
),
(
    'SCP-035',
    'Keter',
    'SCP-035 is stored in a sealed glass case within a reinforced containment chamber. Personnel must not make physical contact with SCP-035 without full hazmat protection. SCP-035 must not be allowed contact with any other SCP objects. Two armed guards must be present during any interaction.',
    'SCP-035 appears to be a white porcelain comedy mask. When placed on a human face, SCP-035 bonds to the host and exudes a highly corrosive and regenerative black slime. SCP-035 is highly intelligent and manipulative, capable of compelling personnel through psychological influence and speech.',
    'assets/images/scp/scp-035.svg',
    'Active'
);
