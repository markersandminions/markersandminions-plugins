// ====== Christmas season (Dec 1 to 25) ======
const XMAS_ON = k => { try{ if (typeof window.__xmas === "boolean") return window.__xmas; }catch(e){} const d = new Date(); return d.getMonth()===11 && d.getDate()<=25 && !!(k && k.xmas===true); };
const daysToXmas = () => { const d = new Date(); return Math.round((new Date(d.getFullYear(),11,25) - new Date(d.getFullYear(),d.getMonth(),d.getDate()))/864e5); };
// ====== Science and social studies content by grade ======
const CONTENT = {
  3:{science:["states of matter and how heat changes them","sound and vibration","light: how it travels, reflects and bends","the Sun, stars and why stars look small","how plants make food and what they need","plant parts and their jobs","life cycles of plants and animals (frogs, butterflies, chickens)","how animals are adapted to their habitats","the water cycle","weather and measuring it","how fossils form","simple machines: lever, ramp, pulley, wheel"],
     social:["reading maps: compass rose, scale, grid, legend","the five regions of the United States","landforms and bodies of water of North America","Canada and its provinces","U.S. geography: coasts, mountains, rivers, deserts and plains","cultures and traditions of different communities","how a community meets its needs (goods and services)","what local, state and national governments do","why communities make rules and laws","citizenship: rights and responsibilities","natural resources and how people use them","immigration and how families brought traditions to America","entrepreneurs and how free markets and trade work","American symbols, holidays and why we celebrate them","famous American inventors and their inventions"]},
  4:{science:["energy: motion, sound, light and heat","electric circuits and conductors","how rocks and minerals form","weathering, erosion and deposition","renewable and nonrenewable resources","the Moon's phases","food chains and producers, consumers, decomposers","how animals sense their surroundings"],
     social:["the first peoples of North America","early explorers and why they sailed","how states join the United States","how a state's economy works: farming, industry, tourism, technology","state government and state constitutions","ecosystems, national parks and conservation","U.S. regions and their landmarks","famous American pioneers and inventors"]},
  5:{science:["properties of matter: mass, volume, magnetism, conductivity","mixtures and solutions","physical and chemical changes","forces, gravity and friction","balanced and unbalanced forces and motion","energy transfer and conductors of heat","the solar system: planets, orbits, scale","why we have seasons and day and night","weather versus climate and air masses","the water cycle and how the ocean shapes weather","human body systems: skeletal, muscular, circulatory, respiratory, digestive, nervous","how organisms are adapted to environments","ecosystems and how energy flows through them","the scientific method and fair tests"],
     social:["Native American cultures of different regions before Europeans arrived","European explorers and their goals","the thirteen colonies: New England, Middle and Southern","daily life in colonial America","causes of the American Revolution","key people and events of the Revolution","the Declaration of Independence","why the Articles of Confederation were replaced","the U.S. Constitution and three branches of government","checks and balances","the Bill of Rights","westward expansion and the Louisiana Purchase","U.S. geography: regions, states and capitals, latitude and longitude","economics: supply and demand, saving and spending","free enterprise, entrepreneurs and American innovation","the Founding Fathers and the ideas of liberty and individual rights"]},
  6:{science:["cells and microscopes","the scientific method and variables","plate tectonics, earthquakes and volcanoes","the layers of the atmosphere","kinetic and potential energy"],
     social:["early humans and archaeology","ancient Mesopotamia","ancient Egypt","ancient Greece and democracy","ancient Rome and the republic","ancient China and India","how historians use primary and secondary sources"]}
};
function contentUnits(k){
  const g = clamp(Math.round(k.grade||4), 3, 5), wk = weekKey();
  const dow = (new Date().getDay()+6)%7;
  if (!k.unit) k.unit = {week: dow >= 3 ? weekKey(new Date(Date.now()+7*864e5)) : wk, sci:0, soc:0};
  else if (k.unit.week < wk) k.unit = {week: wk, sci: (k.unit.sci+1) % CONTENT[g].science.length, soc: (k.unit.soc+1) % CONTENT[g].social.length};
  return {g, sci: CONTENT[g].science[k.unit.sci], soc: CONTENT[g].social[k.unit.soc], day: Math.min(5, (new Date().getDay()+6)%7 + 1)};
}
function historyLens(k, g){
  return "HISTORY: tell history accurately, warmly and age appropriately, balanced and factual. Teach the founding ideas of the United States (liberty, equal rights, self government, the Constitution and the Bill of Rights) with appreciation, and celebrate real achievements, inventions, and the people who built communities and the country. If a hard part of history comes up, state it plainly, briefly and gently, along with how people worked to fix it and live up to those founding ideals. Never present the country as fundamentally bad, and never as flawless. Present facts, not political opinions, and do not take sides on modern political debates.";
}
function contentBlock(k){
  const {g, sci, soc, day} = contentUnits(k);
  const words = g <= 3 ? "200 to 350" : "350 to 600";
  return `CONTENT AREAS: This app is their ONLY science and social studies curriculum, so it must truly TEACH the content, not review or mention it. Assume they know nothing about a topic beyond what the passage teaches. This week's units: science "${sci}" and social studies "${soc}" (school day ${day} of the week). Use them in about one third of the tasks, no more. Each day teach a NEW part of the unit, building from the basics, and start with a one or two sentence recap of what came before, since they may not remember it. Any task that uses this content needs a real teaching passage of ${words} words written for grade ${g}: a # title and ## headings, ideas explained step by step in kid language with concrete examples, every key word in **bold** and explained right where it appears, plus a [picture] with a [caption] or a [sidebar] when it helps. Never give a bare list of facts (no "Fact 1:" lines) or a couple of thin sources. A WRITING task about this content must have a passage with more than enough information for every part they are asked to write (at least two usable facts for each body paragraph or box), and the prompt points them back to the passage. Facts, dates, names and numbers must be correct and kid friendly; nothing frightening. ${historyLens(k, g)} Keep the ELA skill the focus of every question; the content is the reading material. ${XMAS_ON(k) ? "Christmas tasks can blend the two (for example the science of snowflakes, or how Americans have celebrated Christmas through history). " : ""}`;
}
const HOLIDAYS = [["christmas","Christmas"],["easter","Easter"],["hanukkah","Hanukkah"],["thanksgiving","Thanksgiving"],["july4","Fourth of July"],["halloween","Halloween"],["valentines","Valentine's Day"],["stpatricks","St. Patrick's Day"]];
function holidayChecks(k, pre){
  const on = k?.holidays || [];
  return `<div class="holgrid">${HOLIDAYS.map(([id,name]) => `<label class="holchip"><input type="checkbox" id="${pre}-hol-${id}" ${on.includes(id)?"checked":""}><span>${name}</span></label>`).join("")}</div>`;
}
function holidayBlock(k){
  const hs = (k.holidays||[]).filter(h => h!=="christmas").map(h => (HOLIDAYS.find(x=>x[0]===h)||[])[1]).filter(Boolean);
  const today = new Date().toDateString();
  if (!hs.length && !k.traditions) return "HOLIDAYS: do not build tasks around any holiday.";
  return `HOLIDAYS: today is ${today}. This family celebrates ${hs.length ? hs.join(", ") : "only the holidays named here"}${k.traditions ? " (their traditions: "+k.traditions+")" : ""}${(k.holidays||[]).includes("christmas") ? " and Christmas" : ""}. If one of these holidays is within the next two weeks, you may theme one or two tasks around it in a warm, original, age appropriate way. Never build tasks around any holiday this family did not list.`;
}
function xmasBlock(k){ return XMAS_ON(k) ? `SEASON: It is the Christmas countdown (December 1 to 25) and this family celebrates Christmas, so make it cozy and fun. Weave Christmas into about two thirds of the tasks, naturally, in passages, example sentences, spelling sentences, scenarios and prompts: Santa and the North Pole, reindeer, elves, and the family's own traditions they told you about${k.traditions ? " ("+k.traditions+")" : ""}, baking and decorating cookies, gingerbread, hot cocoa, snow, hanging stockings, wrapping gifts, Christmas lights and trees, winter walks, kindness and giving. Mix it with their dragons and other interests, and do not put Christmas in every task. Keep everything original: no real books, songs, movies or copyrighted characters (no Rudolph, Grinch or similar). The skill still gets taught exactly as at its level, and media literacy tasks can use a made up holiday ad, toy shop post or gift guide. Never frightening, never anything about Santa not being real.` : ""; }

// ====== Skill catalog ======
const STRANDS = [
  {id:"spell", name:"Spelling and Word Study"},
  {id:"gram",  name:"Grammar and Punctuation"},
  {id:"read",  name:"Reading and Vocabulary"},
  {id:"deep",  name:"Deep Reading"},
  {id:"trick", name:"Spot the Trick"},
  {id:"std",   name:"Standards Practice"},
  {id:"kitchen", name:"Kitchen Smarts"},
  {id:"write", name:"Writing"},
  {id:"paper", name:"Listen and Write"},
];
const SKILLS = {
  "spell.patterns":{strand:"spell", name:"Spelling patterns", types:["dictation"], guide:"Pick ONE phoneme-grapheme pattern that fits the level (e.g. level 2 digraphs and short vowels, level 3 vowel teams and r-controlled vowels, level 4 trigraphs like tch/dge and less common vowel teams, level 5 to 6 schwa in unstressed syllables, -tion/-sion, -ous, multisyllable words, level 7+ Greek and Latin spellings like ph, ch as /k/, silent letters with history). Teach how the sound maps to the spelling. Orthographic mapping, never trace or rainbow writing."},
  "spell.endings":{strand:"spell", name:"Adding endings", types:["dictation","mc"], guide:"Suffix spelling rules: doubling the final consonant, dropping silent e, changing y to i, plurals -s/-es, and at higher levels -able/-ible, -ance/-ence. Show the base word plus suffix in the mapping."},
  "spell.morph":{strand:"spell", name:"Prefixes, suffixes, roots", types:["mc","dictation"], guide:"Morphology: meaning of prefixes, suffixes, Greek and Latin roots, building and breaking apart words, using parts to figure out meaning of unknown words."},
  "gram.caps":{strand:"gram", name:"Capitals and end marks", types:["fix"], guide:"Capitalize proper nouns, titles, the start of sentences, I; end marks. At higher levels include titles of works, regions, and specific vs general nouns."},
  "gram.commas":{strand:"gram", name:"Commas", types:["fix","mc"], guide:"Commas in series, dates and addresses, after introductory words/clauses, with conjunctions in compound sentences, around appositives and nonessential clauses at higher levels."},
  "gram.dialogue":{strand:"gram", name:"Dialogue punctuation", types:["fix"], guide:"Quotation marks, commas and end marks inside quotes, capitalizing the first word of a quote, split quotes, new paragraph for new speaker (describe in instructions)."},
  "gram.apostrophes":{strand:"gram", name:"Apostrophes", types:["fix","mc"], guide:"Contractions vs possessives, singular vs plural possessives, its vs it's, your vs you're, their/there/they're."},
  "gram.sentences":{strand:"gram", name:"Fragments and run-ons", types:["fix","mc"], guide:"Recognize complete sentences, fix fragments, fix run-ons and comma splices using end marks, conjunctions or semicolons (semicolons at level 6+)."},
  "gram.usage":{strand:"gram", name:"Verb tense and agreement", types:["mc","fix"], guide:"Subject-verb agreement, consistent verb tense, irregular past tense, pronoun agreement, commonly confused words (affect/effect, then/than) at higher levels."},
  "gram.pos":{strand:"gram", name:"Parts of speech", types:["mc"], guide:"Nouns, verbs, adjectives, adverbs, pronouns, prepositions, conjunctions, interjections; at higher levels clauses, phrases and verb moods. Always in the context of a real sentence."},
  "read.inference":{strand:"read", name:"Reading between the lines", types:["mc","open"], guide:"Short original passage. Ask what the text suggests but does not say outright; the answer must be supported by clues in the passage."},
  "read.mainidea":{strand:"read", name:"Main idea and details", types:["mc","open"], guide:"Short original informational passage. Main idea, key supporting details, summarizing."},
  "read.character":{strand:"read", name:"Characters", types:["mc","open"], guide:"Short original story. Character traits shown through actions, words and thoughts; how a character changes; motivation."},
  "read.vocab":{strand:"read", name:"Word meaning from context", types:["mc"], guide:"Short passage with a rich, level-appropriate vocabulary word. Ask its meaning from context clues; the why explains which clues help."},
  "read.figurative":{strand:"read", name:"Figurative language", types:["mc"], guide:"Similes, metaphors, idioms, personification, hyperbole inside a short passage; ask what it means, not just what it is called."},
  "deep.theme":{strand:"deep", name:"Theme and how it grows", types:["open","mc"], guide:"Original story 200 to 400 words. Ask how a theme develops across the text through character choices and consequences, using evidence. Themes are statements, not single words."},
  "deep.craft":{strand:"deep", name:"Author's craft and word choice", types:["mc","open"], guide:"Why an author chose a specific word, image, sentence length or detail; tone and mood; how craft creates an effect on the reader."},
  "deep.structure":{strand:"deep", name:"How a text is built", types:["mc","open"], guide:"How a section, scene, flashback, or paragraph fits the whole; text structures (problem/solution, compare/contrast, cause/effect) in informational text."},
  "deep.perspective":{strand:"deep", name:"Point of view and perspective", types:["mc","open"], guide:"Narrator vs character perspective, dramatic irony, how the same event looks from two perspectives, an author's purpose and stance."},
  "deep.compare":{strand:"deep", name:"Comparing two texts", types:["open"], guide:"Two short original texts on the same topic (label them Text A and Text B in the passage). Compare how they treat the topic, their purposes or perspectives."},
  "trick.fallacy":{strand:"trick", name:"Logical fallacies", types:["mc","open"], guide:"A short everyday argument (kids debating, an ad, a social post, a club meeting, a letter to the editor). Name the fallacy: ad hominem, straw man, false dilemma, slippery slope, bandwagon, appeal to emotion, hasty generalization, red herring, false authority, circular reasoning, cherry picking, false cause. Use the term plus a kid-friendly explanation. At higher levels ask what a fair version of the argument would be."},
  "trick.sources":{strand:"trick", name:"Is this source reliable?", types:["mc","open"], guide:"Describe one or two made-up sources (website, video, post, article) with details like who made it, when, what evidence, who benefits, whether other sources agree. Ask the child to judge reliability and what they would check next (lateral reading)."},
  "trick.selling":{strand:"trick", name:"Selling tactics", types:["mc","open"], guide:"Made-up ads, product pages, influencer posts, game shops. Tactics: fake scarcity, countdown urgency, social proof, influencer endorsement, anchoring with a crossed out price, bundles, free trials that auto renew, in-game currency hiding real cost, dark patterns, fine print. Ask them to name the tactic and what the seller wants them to feel or do."},
  "trick.manipulation":{strand:"trick", name:"Manipulation moves", types:["mc","open"], guide:"Everyday, age appropriate scenarios between friends, siblings, teammates or online. Moves: gaslighting (making someone doubt what they clearly saw, heard or remember), guilt tripping, moving the goalposts, flattery to get something, 'everyone else is allowed', silent treatment pressure, twisting words. Ask them to name the move and what a calm, healthy response could be. Never frightening."},
  "trick.bias":{strand:"trick", name:"Bias and loaded words", types:["mc","open"], guide:"Two versions of the same headline or report using loaded vs neutral words, what got left out, which facts were chosen first, who is quoted. Political examples must be invented and balanced, never about real parties or politicians; focus on the technique."},
  "trick.ai":{strand:"trick", name:"AI, fakes and checking claims", types:["mc","open"], guide:"Confident but wrong chatbot answers, invented quotes or statistics, edited or generated images (clues to look for and why clues alone are not proof), viral posts with no source. Teach checking: who says so, can I find it in two independent reliable places, what would change my mind."},
  "write.sentences":{strand:"write", name:"Sentence building", types:["open"], guide:"Sentence combining, expanding a plain sentence with who/what/when/where/why/how details, varied sentence openings, precise verbs, including swapping a weak or general verb for a sharper one (flew to swooped, soared or darted; said to whispered or snapped). Give a specific small task with base sentences."},
  "write.paragraph":{strand:"write", name:"Paragraphs", types:["open"], guide:"Write one focused paragraph: topic sentence, supporting details or evidence, explanation, closing. Prompt on a topic tied to their interests. Ask for at least one specific detail that only fits this exact topic (something only a bulldog would do, not something any dog does), and a closing sentence that wraps up the idea; make lookFor name both."},
  "write.narrative":{strand:"write", name:"Story craft", types:["open"], guide:"A focused narrative craft move: show don't tell, dialogue that reveals character, sensory details, a strong opening line, slowing down a key moment. Give a short scenario. For show don't tell, ask them to show a feeling through body reactions (heart pounding, shaky hands, a lump in the throat) instead of naming the feeling or adding more plot, keep it to 2 to 4 sentences about one moment, and make lookFor name this."},
  "write.opinion":{strand:"write", name:"Opinion and argument", types:["open"], guide:"Opinion with reasons (younger levels) up to claim, evidence, reasoning and a counterargument with rebuttal (level 5+). Give a kid-relevant debatable question."},
  "write.essay":{strand:"write", name:"Multi paragraph writing", types:["org"], guide:"Informational writing in a graphic organizer: they type ONE sentence per box, so you design the organizer in 'paragraphs'. Scale to level. Level 3 and under: ONE paragraph with 4 to 5 sentence boxes (Topic sentence, Reason or fact, Detail, Detail, Closing sentence). Level 4 to 5: THREE paragraphs (Introduction with a hook and a main idea sentence; one Body paragraph with Topic sentence, Fact or reason, Detail, Explanation; Conclusion with a restated main idea and a final thought). Level 6 and up: FOUR or FIVE paragraphs with two or three body paragraphs, each with a topic sentence, evidence and an explanation. Every slot needs a short kid label naming the sentence's job, a one line 'hint' saying what to write (never the answer), and optionally a 'starter' sentence opener. The prompt is a kid-relevant informational topic tied to their interests (opinion writing is covered by Opinion and argument). When the topic needs facts, give two or three tiny ORIGINAL facts in 'passage'. At most 14 sentence boxes in total."},
  "write.project":{strand:"write", name:"Weekly writing project", hidden:true, types:["proj"], guide:""},
  "write.santa":{strand:"write", name:"Letter to Santa", season:"xmas", types:["org","open"], guide:"CHRISTMAS ONLY. A friendly letter to Santa with the real letter parts: greeting (Dear Santa,), body, closing, and a signature with a comma after the closing word. Use type org from level 4 up and type open below that. For org: ONE or TWO paragraphs of sentence boxes with kid labels such as Say hello, A kind thing I did this year, What I wish for and why, A question for Santa (about the North Pole or the reindeer), Thank you; give the very first box the starter Dear Santa, and make the last box a closing sentence (starter Merry Christmas from) that they finish with their game username or first initial, never their full name. For open: the prompt lists the parts in order on separate lines starting 1., 2. and 3., and lookFor names the greeting with a comma, one kind thing they did, one to three wishes with a reason, a thank you, and a closing signed with their game username or first initial. The letter is sincere and cozy and never asks for anything extravagant."},
  "std.plot":{strand:"std", name:"Plot and story elements", types:["mc","open"], guide:"Original story. Ask how setting, events, conflict and characters work together to build the plot."},
  "std.theme":{strand:"std", name:"Theme", types:["mc","open"], guide:"Original story. Ask for a theme (a full sentence lesson, not one word) and the details that show it."},
  "std.perspective":{strand:"std", name:"Point of view", types:["mc","open"], guide:"Original story. Ask about characters' perspectives, or the narrator's point of view versus a character's, matching the benchmark."},
  "std.poetry":{strand:"std", name:"Poetry", types:["mc","open"], guide:"Write an ORIGINAL short poem in the passage (keep line breaks with \\n). Ask about poem type, rhyme, structure or poetic elements, matching the benchmark."},
  "std.features":{strand:"std", name:"Text features and structure", types:["mc","open"], guide:"Original informational passage that USES the PASSAGE FORMAT markers so the features really appear: a # title, ## headings, **bold** key words, a [picture] with a [caption], a [sidebar], and a [timeline] when it fits. Ask how a feature adds meaning, why the author included it, or which text structure is used."},
  "std.centralidea":{strand:"std", name:"Central idea", types:["mc","open"], guide:"Original informational passage. Ask for the central idea (stated or implied) and how details support it."},
  "std.purpose":{strand:"std", name:"Author's purpose", types:["mc","open"], guide:"Original informational passage (or two short accounts at grade 6). Ask about the author's purpose or perspective and how you can tell."},
  "std.argument":{strand:"std", name:"Claims and evidence", types:["mc","open"], guide:"Original short argument (a letter, article or speech). Ask them to find the claim, the reasons and the evidence, or the type of reasoning at higher grades."},
  "std.summarize":{strand:"std", name:"Summarize", types:["open"], guide:"Original passage. Ask for a short summary in their own words: plot and theme for a story, central idea and key details for informational text. At grade 6, paraphrase a section instead."},
  "std.compare":{strand:"std", name:"Comparing sources", types:["mc","open"], guide:"Two short ORIGINAL texts labeled Text A and Text B. At grades 4 and 5 make one an invented primary source (a diary entry or letter from someone who was there) and one an invented secondary source (an article written later), and say they are made up for practice. Ask them to compare and contrast."},
  "std.rhetoric":{strand:"std", name:"Rhetorical appeals", types:["mc","open"], guide:"Original short speech, letter or ad. Ask which appeal is used: ethos (trust in the speaker), pathos (feelings) or logos (facts and logic), and how."},
  "std.expository":{strand:"std", name:"Expository writing", types:["open"], guide:"Give two ORIGINAL sources in the passage, labeled with ## Source 1 and ## Source 2 headings, on one kid friendly topic; together they must hold more than enough facts for every part of the writing (each source a real short article, not one or two sentences). Ask them to write an informational paragraph that uses facts from both, with an introduction, transitions and a conclusion."},
  "std.research":{strand:"std", name:"Research skills", types:["mc","open"], guide:"A research question plus several invented sources described briefly. Ask which sources are reliable and useful, how to sort notes, or how to narrow the question."},
  "std.academic":{strand:"std", name:"Academic words", types:["mc","open"], guide:"School words used across subjects (analyze, evidence, compare, infer, summarize, sequence, conclude, and so on) used in a sentence. Ask what the word means here or have them use it correctly."},
  "std.context":{strand:"std", name:"Context clues", types:["mc"], guide:"A short passage with a multiple meaning or unfamiliar word or phrase. Ask the meaning from context; at grade 6 include connotation versus denotation."},
  "kitchen.recipes":{strand:"kitchen", name:"Reading recipes", types:["mc","open"], guide:"An ORIGINAL kid friendly recipe in the passage with a title, servings, an Ingredients list (with amounts and abbreviations like tsp, Tbsp, c., oz) and numbered Steps. Ask about order of steps, what to prep first, cooking words (dice, simmer, fold, preheat), reading amounts, or doubling or halving. Healthy everyday dishes most of the time."},
  "kitchen.sort":{strand:"kitchen", name:"Carbs, protein and fiber", types:["mc"], guide:"Sorting foods by what they mostly give your body: carbs (energy), protein (growing muscles, staying full), fiber (digestion, steady energy). Use clear examples. When a food is a mix (beans have protein and fiber, oatmeal has carbs and fiber), say so in the why instead of making it a trick."},
  "kitchen.plate":{strand:"kitchen", name:"Building a balanced meal", types:["mc","open"], guide:"Give a list of what is in the fridge and pantry, or a meal that is missing something. Ask them to build or fix a meal so it has a protein, a fiber food (fruit, vegetable, whole grain or beans) and a carb, and to explain why with reasons."},
  "kitchen.choices":{strand:"kitchen", name:"Thinking about treats", types:["mc","open"], guide:"A short everyday scenario about a kid's day (what they ate, how much they moved, sports, outdoor play, chores). Ask them to think it through: is today a good treat day, or how could they balance the day? Treats are fun and fine, and they fit best on days with lots of healthy food and movement. Help them notice how food makes their body feel."},
  "kitchen.planning":{strand:"kitchen", name:"Meal planning", types:["open","mc"], guide:"Thinking ahead to feed themselves: plan a breakfast, lunch and snack for a busy day (a class, practice or a busy activity night), make a short shopping list from a plan, or decide what to prep the night before (wash fruit, thaw, pack a lunch). Ask them to explain their plan and why it keeps their energy up."},
  "kitchen.write":{strand:"kitchen", name:"Writing a recipe", types:["open"], guide:"Procedural writing: they write their own simple healthy recipe or snack with a title, an ingredients list with amounts and numbered steps that start with action verbs. Checklist or lookFor: amounts listed, steps in order, each step starts with a verb, someone else could follow it."},
  "paper.dictation":{strand:"paper", name:"Sentence dictation", types:["dictation"], guide:"Dictation of whole SENTENCES (put each full sentence in 'word' and a short context line in 'sentence') using recently practiced spelling patterns, capitals and punctuation. Size it to the level: level 4 and under, exactly 3 sentences of 5 to 8 words using only common words and patterns they have practiced; level 5 to 6, 3 sentences of 6 to 10 words; above that, 3 to 4 sentences up to 14 words. Graphemes can be an empty array."},
};

// ====== Florida B.E.S.T. ELA benchmarks (grades 3 to 6, wording shortened in places) ======
const BEST = {
  "R.1.1":{name:"Literary elements", 3:"Explain how one or more characters develop throughout the plot in a literary text.", 4:"Explain how setting, events, conflict, and character development contribute to the plot in a literary text.", 5:"Analyze how setting, events, conflict, and characterization contribute to the plot in a literary text.", 6:"Analyze how the interaction between characters contributes to the development of a plot in a literary text."},
  "R.1.2":{name:"Theme", 3:"Explain a theme and how it develops, using details, in a literary text.", 4:"Explain a stated or implied theme and how it develops, using details, in a literary text.", 5:"Explain how a stated or implied theme develops throughout a literary text.", 6:"Analyze the development of stated or implied theme(s) throughout a literary text."},
  "R.1.3":{name:"Perspective and point of view", 3:"Explain different characters' perspectives in a literary text.", 4:"Identify the narrator's point of view and explain the difference between a narrator's point of view and a character's perspective.", 5:"Describe how an author develops a character's perspective in a literary text.", 6:"Explain the influence of multiple narrators and/or shifts in point of view in a literary text."},
  "R.1.4":{name:"Poetry", 3:"Identify types of poems: free verse, rhymed verse, haiku, and limerick.", 4:"Explain how rhyme and structure create meaning in a poem.", 5:"Explain how figurative language and other poetic elements work together in a poem.", 6:"Describe the impact of various poetic forms on meaning and style."},
  "R.2.1":{name:"Text structure and features", 3:"Explain how text features contribute to meaning and identify the text structures of chronology, comparison, and cause/effect.", 4:"Explain how text features contribute to meaning and identify the text structures of problem/solution, sequence, and description.", 5:"Explain how text structures and/or features contribute to the overall meaning of texts.", 6:"Explain how individual text sections and/or features convey meaning in texts."},
  "R.2.2":{name:"Central idea", 3:"Identify the central idea and explain how relevant details support that idea in a text.", 4:"Explain how relevant details support the central idea, implied or explicit.", 5:"Explain how relevant details support the central idea(s), implied or explicit.", 6:"Analyze the central idea(s), implied or explicit, and its development throughout a text."},
  "R.2.3":{name:"Author's purpose and perspective", 3:"Explain the development of an author's purpose in an informational text.", 4:"Explain an author's perspective toward a topic in an informational text.", 5:"Analyze an author's purpose and/or perspective in an informational text.", 6:"Analyze authors' purpose(s) in multiple accounts of the same event or topic."},
  "R.2.4":{name:"Argument", 3:"Identify an author's claim and explain how an author uses evidence to support the claim.", 4:"Explain an author's claim and the reasons and evidence used to support the claim.", 5:"Track the development of an argument, identifying the specific claim(s), evidence, and reasoning.", 6:"Track the development of an argument, identifying the types of reasoning used."},
  "R.3.1":{name:"Figurative language", 3:"Identify and explain metaphors, personification, and hyperbole in text(s).", 4:"Explain how figurative language contributes to meaning in text(s).", 5:"Analyze how figurative language contributes to meaning in text(s).", 6:"Explain how figurative language contributes to tone and meaning in text(s)."},
  "R.3.2":{name:"Summarize and paraphrase", 3:"Summarize a text to enhance comprehension: plot and theme for literary texts, central idea and relevant details for informational texts.", 4:"Summarize a text to enhance comprehension: plot and theme for literary texts, central idea and relevant details for informational texts.", 5:"Summarize a text to enhance comprehension.", 6:"Paraphrase content from grade-level texts."},
  "R.3.3":{name:"Comparative reading", 3:"Compare and contrast how two authors present information on the same topic or theme.", 4:"Compare and contrast accounts of the same event using primary and/or secondary sources.", 5:"Compare and contrast primary and secondary sources related to the same topic.", 6:"Compare and contrast how authors from different time periods address the same or related topics."},
  "R.3.4":{name:"Rhetoric", 6:"Identify rhetorical appeals in a text."},
  "C.1.1":{name:"Handwriting (cursive)", 3:"Write in cursive all upper- and lowercase letters.", 4:"Demonstrate legible cursive writing skills.", 5:"Demonstrate fluent and legible cursive writing skills."},
  "C.1.2":{name:"Narrative writing", 3:"Write personal or fictional narratives using a logical sequence of events, descriptive details, dialogue, transitions, and an ending.", 4:"Write personal or fictional narratives using a logical sequence of events and effective narrative techniques.", 5:"Write personal or fictional narratives using a logical sequence of events, transitions, dialogue, and descriptive details.", 6:"Write personal or fictional narratives using narrative techniques, precise words and phrases, and figurative language."},
  "C.1.3":{name:"Opinion and argument writing", 3:"Write opinions about a topic or text with reasons supported by details, transitions, and a conclusion.", 4:"Write to make a claim supporting a perspective with logical reasons, evidence from multiple sources, elaboration, and transitions.", 5:"Write to make a claim supporting a perspective with logical reasons, relevant evidence from sources, elaboration, and varied transitions.", 6:"Write arguments to support claims with logical reasoning, relevant evidence from sources, elaboration, and varied transitions."},
  "C.1.4":{name:"Expository writing", 3:"Write expository texts about a topic using one or more sources, with an introduction, facts and details, elaboration, transitions, and a conclusion.", 4:"Write expository texts about a topic using multiple sources, elaboration, and an organizational structure with transitions.", 5:"Write expository texts about a topic using multiple sources, elaboration, and an organizational structure with varied transitions.", 6:"Write expository texts to explain and/or analyze information from multiple sources, using relevant information and a logical organizational structure."},
  "C.1.5":{name:"Revising and editing", 3:"Improve writing by planning, revising, and editing.", 4:"Improve writing by planning, revising, and editing.", 5:"Improve writing by planning, revising, and editing.", 6:"Improve writing by planning, revising, and editing, considering feedback."},
  "C.3.1":{name:"Conventions", 3:"Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level.", 4:"Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level.", 5:"Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level.", 6:"Follow the rules of standard English grammar, punctuation, capitalization, and spelling appropriate to grade level."},
  "C.4.1":{name:"Research", 3:"Conduct research to answer a question, organizing information about the topic from multiple sources.", 4:"Conduct research to answer a question, organizing information about the topic, using multiple valid sources.", 5:"Conduct research to answer a question, organizing information about the topic and using multiple reliable and valid sources.", 6:"Conduct research to answer a question, drawing on multiple reliable and valid sources, and refocusing the inquiry when appropriate."},
  "V.1.1":{name:"Academic vocabulary", 3:"Use grade-level academic vocabulary appropriately in speaking and writing.", 4:"Use grade-level academic vocabulary appropriately in speaking and writing.", 5:"Use grade-level academic vocabulary appropriately in speaking and writing.", 6:"Integrate academic vocabulary appropriate to grade level in speaking and writing."},
  "V.1.2":{name:"Morphology", 3:"Use knowledge of grade-level Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words.", 4:"Apply knowledge of common Greek and Latin roots, base words, and affixes to determine the meaning of unfamiliar words.", 5:"Apply knowledge of Greek and Latin roots and affixes to determine the meaning of unfamiliar words.", 6:"Apply knowledge of Greek and Latin roots and affixes to determine meanings of words and phrases."},
  "V.1.3":{name:"Context and connotation", 3:"Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words.", 4:"Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases.", 5:"Use context clues, figurative language, word relationships, reference materials, and/or background knowledge to determine the meaning of multiple-meaning and unknown words and phrases.", 6:"Use context, figurative language, word relationships, reference materials, and/or background knowledge to determine connotative and denotative meanings of words and phrases."},
  "F.1.3":{name:"Phonics and word analysis", 3:"Use knowledge of grade-level phonics and word-analysis skills to decode words.", 4:"Use knowledge of grade-level phonics and word-analysis skills to decode words.", 5:"Use knowledge of grade-level phonics and word-analysis skills to decode words."},
};
// which benchmark each existing skill practices
const SKILL_STD = {"read.character":"R.1.1","read.inference":"R.1.1","read.mainidea":"R.2.2","read.vocab":"V.1.3","read.figurative":"R.3.1",
  "deep.theme":"R.1.2","deep.craft":"R.3.1","deep.structure":"R.2.1","deep.perspective":"R.1.3","deep.compare":"R.3.3",
  "trick.fallacy":"R.2.4","trick.sources":"C.4.1","trick.selling":"R.3.4","trick.bias":"R.2.3","trick.ai":"C.4.1",
  "spell.patterns":"F.1.3","spell.endings":"C.3.1","spell.morph":"V.1.2",
  "gram.caps":"C.3.1","gram.commas":"C.3.1","gram.dialogue":"C.3.1","gram.apostrophes":"C.3.1","gram.sentences":"C.3.1","gram.usage":"C.3.1","gram.pos":"C.3.1",
  "write.sentences":"C.1.5","write.paragraph":"C.1.4","write.narrative":"C.1.2","write.opinion":"C.1.3",
  "paper.copy":"C.3.1","paper.dictation":"C.3.1"};
// grade the benchmark is pulled from: their grade, or the next grade once they are working above it
function stdGradeFor(k, sid){
  const fam = SKILL_STD[sid], b = BEST[fam]; if (!b) return null;
  const g = k.grade || 4, lvl = k.skills[sid]?.level || g;
  let want = lvl >= g + 1 ? g + 1 : g;
  const have = [3,4,5,6].filter(x => b[x]);
  if (!have.length) return null;
  return have.reduce((best,x) => Math.abs(x-want) < Math.abs(best-want) ? x : best, have[0]);
}
const stdCode = (k, sid) => { const g = stdGradeFor(k, sid); return g ? `ELA.${g}.${SKILL_STD[sid]}` : ""; };

SKILL_STD["std.plot"]="R.1.1"; SKILL_STD["std.theme"]="R.1.2"; SKILL_STD["std.perspective"]="R.1.3"; SKILL_STD["std.poetry"]="R.1.4";
SKILL_STD["std.features"]="R.2.1"; SKILL_STD["std.centralidea"]="R.2.2"; SKILL_STD["std.purpose"]="R.2.3"; SKILL_STD["std.argument"]="R.2.4";
SKILL_STD["std.summarize"]="R.3.2"; SKILL_STD["std.compare"]="R.3.3"; SKILL_STD["std.rhetoric"]="R.3.4"; SKILL_STD["std.cursive"]="C.1.1";
SKILL_STD["kitchen.recipes"]="R.2.1"; SKILL_STD["kitchen.plate"]="C.1.3"; SKILL_STD["kitchen.planning"]="C.1.4"; SKILL_STD["kitchen.write"]="C.1.4";
SKILL_STD["std.expository"]="C.1.4"; SKILL_STD["std.research"]="C.4.1"; SKILL_STD["std.academic"]="V.1.1"; SKILL_STD["std.context"]="V.1.3";
SKILL_STD["write.essay"]="C.1.4";
// BEGIN_DEFAULTS
// A new child starts from the grade the grown-up picks. Every skill starts at that grade and moves on its own.
function makeKid(id, info){
  info = info || (window.MMWL?.children||[]).find(c => c.id===id) || {};
  const g = clamp(Math.round(+info.grade || 3), 1, 8);
  const on = ["spell","gram","read","write","kitchen"];
  if (g >= 3) on.push("trick", "std");
  if (g >= 4) on.push("deep");
  if (g <= 4) on.push("paper");
  const start = {spell:g, gram:g, read:g+0.5, deep:g, trick:g, write:g, std:g, kitchen:g, paper:g};
  const skills = {};
  for (const [sid,s] of Object.entries(SKILLS)){
    skills[sid] = {on: on.includes(s.strand), focus:false, level: clamp(start[s.strand] ?? g, 1, 12), acc:0.6, n:0, last:""};
  }
  return {id, name: info.username || "Explorer", age: g + 5, grade: g, perSession: g <= 3 ? 6 : 7, pencilFirst:false,
    interests:"", notes:"", skills, stars:0, streak:0, lastDay:"", current:null, next:null, recent:[],
    lessonMode:"always", readBoost:0, scaffold: g <= 4 ? "boxes" : "essay", lockShop:true, xmas:false, holidays:[], color: info.color || "green"};
}
// END_DEFAULTS

// ====== Starter set (used only when quests can't be built) ======
const STARTER = [
 {type:"mc", skill:"read.inference", title:"The empty nest", passage:"Mara checked the garden every morning. On Monday, three speckled eggs sat in the nest by the gate. On Thursday, the nest was empty, but tiny gray feathers clung to its rim, and a robin kept swooping low over the lettuce, calling and calling.", question:"What most likely happened to the eggs?", choices:["They hatched and the babies are nearby","A cat ate them","Mara moved them","They blew away in the wind"], answer:0, hint:"Look at the feathers and what the robin is doing.", why:"Tiny feathers and a parent bird calling close by suggest the eggs hatched and the young birds are near."},
 {type:"mc", skill:"trick.fallacy", title:"The pizza debate", passage:"Theo: \"We should have pizza night on Fridays.\"\nJune: \"So you want us eating pizza every single day until we're sick? No way.\"", question:"What is June doing?", choices:["Straw man: twisting Theo's idea into a bigger, sillier one","Bandwagon: saying everyone agrees","Ad hominem: insulting Theo","Giving a fair reason"], answer:0, hint:"Did Theo say every day?", why:"Theo asked for one night a week. June argued against a made up version that is easier to knock down. That's a straw man."},
 {type:"mc", skill:"trick.selling", title:"Only 2 left!", passage:"DRAGON GLOW PENS\nWas $29.99  Now $12.99\nOnly 2 left in stock! 47 people are looking at this right now.\nSale ends in 09:58", question:"Which tactics is this page using?", choices:["Fake scarcity, urgency and price anchoring","Only honest product facts","A celebrity endorsement","A money back guarantee"], answer:0, hint:"Look at the timer, the crossed out price, and the 'only 2 left'.", why:"The countdown and 'only 2 left' rush you (urgency and scarcity). The big crossed out price makes $12.99 feel like a steal (anchoring), even if it was never really $29.99."},
 {type:"mc", skill:"trick.manipulation", title:"That's not what happened", passage:"Ava promised to save Lily a seat at lunch. When Lily came, the seat was taken. Lily said, \"You said you'd save it.\" Ava answered, \"I never said that. You always make things up. You're so dramatic.\"", question:"Lily clearly remembers the promise. What move is Ava using?", choices:["Gaslighting: making Lily doubt her own memory","Moving the goalposts","Flattery","A fair apology"], answer:0, hint:"Ava is trying to make Lily question what she knows happened.", why:"Denying something clearly said and calling the other person dramatic tries to make them doubt their own memory. A calm reply: 'I remember it differently. I'd like you to keep your promises.'"},
 {type:"fix", skill:"gram.caps", title:"Fix it up", instructions:"Fix the capital letters and add an end mark.", sentence:"on saturday my sister and i went to lake tarpon with grandma", answer:"On Saturday my sister and I went to Lake Tarpon with Grandma.", why:"Capitalize the first word, days of the week, I, place names, and Grandma when it's used as a name. End with a period.",
   lesson:{title:"When do we use capital letters?", rule:"Every sentence starts with a capital letter. Names of people, places and days get capitals too. The word I is always a capital.", examples:[{text:"{O}n {M}onday {I} fed the hens.", note:"First word, a day, and the word I"},{text:"{M}aya lives in {T}ampa.", note:"A person's name and a place name"}], check:{q:"Which one is written correctly?", choices:["we went to the park on friday.","We went to the park on Friday."], answer:1, why:"The first word and the day both need capitals."}}},
 {type:"fix", skill:"gram.dialogue", title:"Who said it?", instructions:"Add the missing quotation marks, comma and capital.", sentence:"the dragon roared you will never take my gold", answer:"The dragon roared, \"You will never take my gold!\"", why:"Put quotation marks around the exact words, a comma before the quote, and capitalize the first word inside the quote.",
   lesson:{title:"When do we use quotation marks?", rule:"Quotation marks go around the exact words someone says out loud. Put a comma after words like said or asked. The first word inside the quotation marks gets a capital.", examples:[{text:"Maya said{,} {\"}{C}an I feed the hens?{\"}", note:"Comma after said, capital C, marks around her words"},{text:"Mom asked{,} {\"}{W}here are your boots?{\"}", note:"The question mark stays inside the quotation marks"}], check:{q:"Which one is punctuated correctly?", choices:["Theo said \"let's go.\"","Theo said, \"Let's go.\""], answer:1, why:"It needs a comma after said and a capital L."}}},
 {type:"dictation", skill:"spell.patterns", title:"Long A team", pattern:"Long a spelled ai and ay", teach:"The long a sound has two common spellings. Use ai in the middle of a word (rain) and ay at the end (play).", words:[{word:"rain",sentence:"The rain tapped on the roof.",graphemes:["r","ai","n"]},{word:"play",sentence:"Let's play outside.",graphemes:["p","l","ay"]},{word:"paint",sentence:"I will paint a dragon.",graphemes:["p","ai","n","t"]},{word:"stay",sentence:"Can you stay for dinner?",graphemes:["s","t","ay"]},{word:"trail",sentence:"We hiked the trail.",graphemes:["t","r","ai","l"]},{word:"gray",sentence:"The sky was gray.",graphemes:["g","r","ay"]}]},
 {type:"open", skill:"write.sentences", title:"Make it bigger", prompt:"Make this plain sentence exciting by adding when, where and how: \"The dog ran.\"", lookFor:["Tells when","Tells where","Tells how (a strong verb or adverb)","Is one complete sentence"], example:"Early this morning, the shaggy dog raced across the wet field, ears flapping like flags."},
 {type:"mc", skill:"deep.craft", title:"Why that word?", passage:"The old house didn't creak. It groaned, low and long, like it was tired of holding itself up.", question:"Why did the author choose \"groaned\" instead of \"creaked\"?", choices:["To make the house feel alive, old and weary","Because groaned is a shorter word","To show the house is brand new","To make the reader laugh"], answer:0, hint:"Who usually groans?", why:"People groan when they're tired or hurting. The word gives the house a tired, almost living feeling that builds a heavy mood."},
];

// ====== Utilities ======
const $ = s => document.querySelector(s);
const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const paras = s => esc(s).split(/\n{2,}/).map(p => `<p>${p.replace(/\n/g,"<br>")}</p>`).join("");
const dayKey = (d=new Date()) => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;
const daysBetween = (a,b) => Math.round((new Date(b+"T12:00") - new Date(a+"T12:00"))/864e5);
const clamp = (x,a,b) => Math.max(a, Math.min(b, x));
const STAR = `<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8z"/></svg>`;
const SPEAK = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4zm12.5 3a4.5 4.5 0 0 0-2.5-4v8a4.5 4.5 0 0 0 2.5-4zM14 3.2v2.1a7 7 0 0 1 0 13.4v2.1a9 9 0 0 0 0-17.6z"/></svg>`;
const PENCIL = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17.25V21h3.75L17.8 9.94l-3.75-3.75L3 17.25zm17.7-10.2a1 1 0 0 0 0-1.42l-2.33-2.33a1 1 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>`;
const PIC = `<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4" width="19" height="16" rx="3" fill="#fff6d6" stroke="#d7b45a" stroke-width="1.6"/><circle cx="8.5" cy="9.5" r="2" fill="#ffc23d"/><path d="M4 18l5-5 3.5 3.5L15 14l5 4" fill="none" stroke="#7fb36b" stroke-width="1.8" stroke-linejoin="round"/></svg>`;
const richText = t => esc(t).replace(/\*\*([^*]+?)\*\*/g, '<b class="bw">$1</b>');
function richPassage(src){
  const lines = String(src||"").replace(/\r/g,"").split("\n");
  let out = "", para = [], list = [];
  const flush = () => { if (para.length){ out += `<p>${para.map(richText).join("<br>")}</p>`; para = []; } if (list.length){ out += `<ul class="plist">${list.map(x=>`<li>${richText(x)}</li>`).join("")}</ul>`; list = []; } };
  const fig = (desc, cap, photo) => `<figure class="pfig"${photo && S.photos ? ` data-photo="${esc(String(desc).slice(0,80))}"` : ""}><div class="pframe">${PIC}<span>${richText(desc)}</span></div>${cap?`<figcaption>${richText(cap)}</figcaption>`:""}</figure>`;
  for (let i=0; i<lines.length; i++){
    const l = lines[i].trim(); let m;
    if (!l){ flush(); continue; }
    if ((m = l.match(/^#\s+(.+)/)) || (m = l.match(/^Title:\s*(.+)/i))){ flush(); out += `<h3 class="ptitle">${richText(m[1])}</h3>`; continue; }
    if ((m = l.match(/^##+\s+(.+)/)) || (m = l.match(/^(?:Heading|Subheading|Section):\s*(.+)/i))){ flush(); out += `<h4 class="phead">${richText(m[1])}</h4>`; continue; }
    if ((m = l.match(/^\[(?:sidebar|box|tip)(?::\s*([^\]]*))?\]\s*(.*)/i))){ flush(); out += `<aside class="psidebar">${m[1]?`<b>${esc(m[1])}</b>`:""}<div>${richText(m[2])}</div></aside>`; continue; }
    if ((m = l.match(/^Sidebar:\s*(.+)/i))){ flush(); out += `<aside class="psidebar"><div>${richText(m[1])}</div></aside>`; continue; }
    if ((m = l.match(/^\[(picture|photo|image|diagram)\]\s*(.+)/i))){ flush(); const nx = (lines[i+1]||"").trim().match(/^(?:\[caption\]|Caption:)\s*(.+)/i); if (nx) i++; out += fig(m[2], nx ? nx[1] : "", !/^diagram$/i.test(m[1])); continue; }
    if ((m = l.match(/^Caption\s*\(([^)]*)\):\s*(.+)/i))){ flush(); out += fig(m[1].replace(/^under\s+/i,""), m[2]); continue; }
    if ((m = l.match(/^(?:\[caption\]|Caption:)\s*(.+)/i))){ flush(); out += `<figure class="pfig"><figcaption>${richText(m[1])}</figcaption></figure>`; continue; }
    if ((m = l.match(/^\[timeline\]\s*(.+)/i)) || (m = l.match(/^Timeline:\s*(.+)/i))){ flush(); out += `<ol class="ptimeline">${m[1].split(/\s*[|;]\s*/).filter(Boolean).map(x=>`<li>${richText(x)}</li>`).join("")}</ol>`; continue; }
    if ((m = l.match(/^Bold words?:\s*(.+)/i))){ flush(); out += `<p>Key word: <b class="bw">${esc(m[1])}</b></p>`; continue; }
    if ((m = l.match(/^[-•]\s+(.+)/))){ if (para.length){ const keep = list; list = []; flush(); list = keep; } list.push(m[1]); continue; }
    if (list.length) flush();
    para.push(l);
  }
  flush();
  return out;
}
const weekKey = (d=new Date()) => { const x = new Date(d); x.setDate(x.getDate() - ((x.getDay()+6)%7)); return dayKey(x); };
function weakSkills(k){
  const wk = weekKey();
  if (!(k.weak && k.weak.week===wk && Array.isArray(k.weak.ids))){
    const ids = Object.entries(k.skills||{}).filter(([id,s]) => s.on && SKILLS[id] && !SKILLS[id].season && (s.n||0) >= 2)
      .sort((a,b) => (a[1].acc - b[1].acc) || (a[1].level - b[1].level)).slice(0,3).map(([id])=>id);
    k.weak = {week: wk, ids};
  }
  return k.weak.ids.filter(id => k.skills[id]?.on && SKILLS[id]);
}
const isWeak = (k, sid) => !!k && weakSkills(k).includes(sid);
const isSchoolDay = (d=new Date()) => d.getDay()>=1 && d.getDay()<=5;
const tomorrowKey = () => dayKey(new Date(Date.now()+864e5));
const lvlLabel = l => { const r = Math.round(l*2)/2; return (r%1? r.toFixed(1): String(r)); };
const shuffleMC = it => { const order = it.choices.map((_,i)=>i).sort(()=>Math.random()-.5); it.answer = order.indexOf(it.answer); it.choices = order.map(i=>it.choices[i]);
  if (it.evidence){ const ev = it.evidence, o2 = ev.choices.map((_,i)=>i).sort(()=>Math.random()-.5); ev.answer = o2.indexOf(ev.answer); ev.choices = o2.map(i=>ev.choices[i]); }
  return it; };
let _voice = null;
// Pick the most natural voice the device has: Edge's online Natural voices, then Chrome's Google voice, then Apple Premium or Enhanced voices, then the default.
function pickVoice(){
  try{
    const bad = /compact|espeak|novelty|bells|whisper|zarvox|trinoids|bad news|cellos|organ|boing|bubbles|jester|albert|fred|junior|kathy|ralph|eddy|flo\b|grandma|grandpa|rocko|sandy|shelley|reed|superstar|good news|wobble|hysterical/i;
    const vs = speechSynthesis.getVoices().filter(v => /^en[-_](US|GB|AU|CA)/i.test(v.lang) && !bad.test(v.name));
    const score = v => { const n = v.name+" "+(v.voiceURI||""); let x = 0;
      if (/online.*natural|natural.*online/i.test(n)) x += 100;
      else if (/natural|neural/i.test(n)) x += 80;
      if (/^google us english/i.test(v.name)) x += 70;
      if (/premium/i.test(n)) x += 60; else if (/enhanced/i.test(n)) x += 50;
      if (/^google/i.test(v.name)) x += 20;
      if (/en[-_]US/i.test(v.lang)) x += 5;
      return x; };
    const best = vs.sort((a,b)=>score(b)-score(a))[0];
    return best && score(best) >= 20 ? best : null;
  }catch(e){ return null; }
}
try{ speechSynthesis.addEventListener("voiceschanged", ()=>{ _voice = pickVoice(); }); }catch(e){}
// Long text is read a few sentences at a time, because some browsers cut a long reading off partway.
function chunkText(text, max){
  const parts = String(text||"").replace(/\s+/g," ").replace(/([.!?,;:])(\s*[.,;:])+/g,"$1").match(/[^.!?]+[.!?]+["'”’)]*\s*|[^.!?]+$/g) || [];
  const chunks = []; let cur = "";
  for (const p of parts){ if ((cur+p).length > max && cur){ chunks.push(cur.trim()); cur = p; } else cur += p; }
  if (cur.trim()) chunks.push(cur.trim());
  return chunks;
}
// Natural Google voice (made on the server and saved), with the device voice as a backup.
let _sayId = 0, _aud = null, _ttsOff = false;
const SILENT = "data:audio/mpeg;base64,SUQzBAAAAAAAI1RTU0UAAAAPAAADTGF2ZjYwLjE2LjEwMAAAAAAAAAAAAAAA//NwwAAAAAAAAAAAAEluZm8AAAAPAAAABAAAAlgAenp6enp6enp6enp6enp6enp6enp6enp6pqampqampqampqampqampqampqampqamptPT09PT09PT09PT09PT09PT09PT09PT09P/////////////////////////////////AAAAAExhdmM2MC4zMQAAAAAAAAAAAAAAACQCcQAAAAAAAAJY+/rsqgAAAAAAAAAAAAAAAAD/80DEAAAAA0gAAAAATEFNRTMuMTAwVVVVVVVVVVVVVUxBTUUzLjEwMFVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVf/zQsRbAAADSAAAAABVVVVVVVVVVVVVVVVVVVVVVVVVVUxBTUUzLjEwMFVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVf/zQMSkAAADSAAAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVV//NCxKMAAANIAAAAAFVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVV";
function say(text, rate){
  hush(); const id = ++_sayId;
  if (!MMWL.tts || _ttsOff){ deviceSay(text, rate); return; }
  const chunks = chunkText(text, 900); if (!chunks.length) return;
  // Start the player during the tap itself, so iPhones and iPads let it play once the audio arrives.
  try{ if (!_aud) _aud = new Audio(); _aud.src = SILENT; _aud.play().catch(()=>{}); }catch(e){}
  const urls = chunks.map(c => API.req("POST","/speak",{text:c, rate: rate||.95}).then(r => r.url));
  urls.forEach(p => p.catch(()=>{}));
  (async () => {
    for (let i = 0; i < chunks.length; i++){
      if (id !== _sayId) return;
      let url; try{ url = await urls[i]; }catch(e){ if (e && (e.code==="mmwl_voice_off")) _ttsOff = true; if (id === _sayId) deviceSay(chunks.slice(i).join(" "), rate); return; }
      if (id !== _sayId) return;
      const ok = await new Promise(res => { try{ if (!_aud) _aud = new Audio(); const a = _aud; a.onended = () => res(true); a.onerror = () => res(false); a.src = url; a.play().catch(err => res(id !== _sayId)); }catch(e){ res(false); } });
      if (!ok){ if (id === _sayId) deviceSay(chunks.slice(i).join(" "), rate); return; }
    }
  })();
}
function deviceSay(text, rate){
  try{ speechSynthesis.cancel(); if (!_voice) _voice = pickVoice();
    const chunks = chunkText(text, 220);
    chunks.forEach(c => { const u = new SpeechSynthesisUtterance(c.trim()); if (_voice){ u.voice = _voice; u.lang = _voice.lang; } u.rate = rate || .9; speechSynthesis.speak(u); });
  }catch(e){}
}
function hush(){ _sayId++; try{ if (_aud){ _aud.onended = _aud.onerror = null; _aud.pause(); } }catch(e){} try{ speechSynthesis.cancel(); }catch(e){} }
const canSpeak = (()=>{ try{ return !!MMWL.tts || "speechSynthesis" in window; }catch(e){ return false; } })();
function norm(s){ return String(s||"").replace(/[‘’]/g,"'").replace(/[“”]/g,'"').replace(/\s+/g," ").trim(); }
function wordDiff(from, to){ // highlight words in `to` that are not in `from` (LCS)
  const a = norm(from).split(" "), b = norm(to).split(" ");
  const m = a.map(()=>Array(b.length+1).fill(0)); m.push(Array(b.length+1).fill(0));
  for(let i=a.length-1;i>=0;i--) for(let j=b.length-1;j>=0;j--) m[i][j] = a[i]===b[j] ? m[i+1][j+1]+1 : Math.max(m[i+1][j], m[i][j+1]);
  let i=0,j=0,out=[]; while(j<b.length){ if(i<a.length && a[i]===b[j]){ out.push(esc(b[j])); i++; j++; } else if(i<a.length && m[i+1][j]>=m[i][j+1]) i++; else { out.push(`<ins>${esc(b[j])}</ins>`); j++; } }
  return out.join(" ");
}

// ====== Fun: confetti, sounds, toasts ======
const FX = (() => {
  const cv = document.getElementById("fx"), ctx = cv.getContext("2d");
  const COLORS = ["#ff5a5f","#3d8bff","#ffb800","#22b06b","#8f5bff","#00b5c8","#ff4f7b"];
  let parts = [], raf = 0, ac = null;
  let muted = false; try{ muted = localStorage.getItem("wordlab-muted")==="1"; }catch(e){}
  const calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
  function size(){ const d = devicePixelRatio||1; cv.width = innerWidth*d; cv.height = innerHeight*d; ctx.setTransform(d,0,0,d,0,0); }
  addEventListener("resize", size); size();
  function tick(){
    ctx.clearRect(0,0,innerWidth,innerHeight);
    parts = parts.filter(p => p.y < innerHeight+40 && p.life-- > 0);
    for (const p of parts){
      p.vy += p.g; p.vx *= .99; p.x += p.vx; p.y += p.vy; p.r += p.vr;
      ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.r); ctx.fillStyle = p.c;
      if (p.shape===0) ctx.fillRect(-p.s/2,-p.s/4,p.s,p.s/2);
      else if (p.shape===1){ ctx.beginPath(); ctx.arc(0,0,p.s/3,0,7); ctx.fill(); }
      else { ctx.beginPath(); for(let i=0;i<5;i++){ const a=i*1.2566-1.5708; ctx.lineTo(Math.cos(a)*p.s/2,Math.sin(a)*p.s/2); const b=a+.6283; ctx.lineTo(Math.cos(b)*p.s/5,Math.sin(b)*p.s/5);} ctx.fill(); }
      ctx.restore();
    }
    raf = parts.length ? requestAnimationFrame(tick) : 0;
  }
  function burst(n=90, x=innerWidth/2, y=innerHeight*0.45, spread=1){
    if (calm) n = Math.min(n, 20);
    for (let i=0;i<n;i++){ const a = Math.random()*Math.PI*2, v = (4+Math.random()*9)*spread;
      parts.push({x, y, vx:Math.cos(a)*v, vy:Math.sin(a)*v-6, g:.32, r:Math.random()*6, vr:(Math.random()-.5)*.4, s:8+Math.random()*9, c:COLORS[i%COLORS.length], shape:i%3, life:220}); }
    if (!raf) raf = requestAnimationFrame(tick);
  }
  function rain(ms=2600){
    const end = Date.now()+ms;
    (function drop(){ for (let i=0;i<(calm?2:6);i++) parts.push({x:Math.random()*innerWidth, y:-20, vx:(Math.random()-.5)*2, vy:2+Math.random()*3, g:.06, r:Math.random()*6, vr:(Math.random()-.5)*.3, s:9+Math.random()*9, c:COLORS[Math.floor(Math.random()*COLORS.length)], shape:Math.floor(Math.random()*3), life:500});
      if (!raf) raf = requestAnimationFrame(tick); if (Date.now()<end) setTimeout(drop, 60); })();
  }
  function tone(notes, type="sine", gap=.09, vol=.18){
    if (muted) return;
    try{ ac = ac || new (window.AudioContext||window.webkitAudioContext)(); if (ac.state==="suspended") ac.resume();
      notes.forEach((f,i) => { const o = ac.createOscillator(), g = ac.createGain(), t = ac.currentTime + i*gap;
        o.type = type; o.frequency.value = f; g.gain.setValueAtTime(0,t); g.gain.linearRampToValueAtTime(vol,t+.02); g.gain.exponentialRampToValueAtTime(.001,t+.35);
        o.connect(g).connect(ac.destination); o.start(t); o.stop(t+.4); });
    }catch(e){}
  }
  let tt = 0;
  function toast(text, kind="good"){ const el = document.getElementById("toast"); el.textContent = text; el.className = kind+" show"; clearTimeout(tt); tt = setTimeout(()=>{ el.className = kind; }, 1700); }
  return {
    burst, rain, toast,
    win(big){ tone(big ? [523,659,784,1047] : [523,784], "triangle"); burst(big?110:50); },
    yay(){ tone([784,988,1175,1568,1319,1568], "triangle", .11); rain(3000); setTimeout(()=>burst(120, innerWidth*.3, innerHeight*.4),300); setTimeout(()=>burst(120, innerWidth*.7, innerHeight*.4),700); },
    oops(){ tone([220,185], "sine", .12, .12); },
    tick(){ tone([880], "triangle", .05, .1); },
    level(){ tone([659,880,1175], "square", .08, .06); },
    get muted(){ return muted; },
    toggle(){ muted = !muted; try{ localStorage.setItem("wordlab-muted", muted?"1":"0"); }catch(e){} },
  };
})();
const CHEERS = ["Yes!","Nailed it!","Boom!","You got it!","Brilliant!","Spot on!","Super!","Woo hoo!"];
const NICE = ["Nice work!","Getting there!","Good thinking!","Almost perfect!"];
const pickOne = a => a[Math.floor(Math.random()*a.length)];
const STRAND_COLOR = {spell:"#ee9461", gram:"#5b8fcc", read:"#5c9e63", deep:"#9d80d2", trick:"#ed758a", std:"#397e83", kitchen:"#c0874a", write:"#d9a520", paper:"#4f9aa0"};

// ====== State and storage ======
const S = { view:"home", kid:null, kids:{}, db:null, sample:null, imgOK:false, mode:"db", parentTab:null, gen:null, msg:"", parentOK:false };
let RT = {}; // per-task runtime

// ====== Website connection (replaces the artifact's sample and db) ======
const API = {
  async req(method, path, body, timeoutMs, retried){
    let r; const ac = timeoutMs ? new AbortController() : null; const tt = ac ? setTimeout(() => ac.abort(), timeoutMs) : null;
    try{
      r = await fetch(MMWL.rest + path, {method, credentials:"same-origin", headers:{"Content-Type":"application/json", "X-WP-Nonce":MMWL.nonce}, body: body===undefined ? undefined : JSON.stringify(body), signal: ac ? ac.signal : undefined});
    }catch(e){ if (tt) clearTimeout(tt); if (ac && ac.signal.aborted) throw {code:"timeout", message:"That took too long."}; throw {code:"network", message:"The internet connection dropped. Check it and try again."}; }
    if (tt) clearTimeout(tt);
    let data = null; try{ data = await r.json(); }catch(e){}
    if (!r.ok){
      let code = data?.code || ("http_"+r.status);
      if (r.status===429 && code!=="daily_limit") code = "rate_limited";
      if (code==="rest_cookie_invalid_nonce" && !retried && await refreshNonce()) return API.req(method, path, body, timeoutMs, true);
      if (code==="rest_cookie_invalid_nonce" || r.status===401) code = "logged_out";
      throw {code, message: data?.message || "Something went wrong.", status:r.status};
    }
    return data;
  }
};
// The page's security pass for talking to the site expires after about a day. If the app was left open,
// get a fresh one quietly (the family is usually still logged in) instead of showing an error.
async function refreshNonce(){
  try{
    const t = (await (await fetch(MMWL.ajax || "/wp-admin/admin-ajax.php?action=mmwl_nonce", {credentials:"same-origin", cache:"no-store"})).text()).trim();
    if (/^[0-9a-f]{8,12}$/.test(t)){ MMWL.nonce = t; return true; }
  }catch(e){}
  return false;
}
function makeSample(){
  const ask = (prompt, opts, kind) => API.req("POST", "/generate", {prompt, kind, tier: (opts||{}).modelTier==="quick" ? "quick" : "main"}, (opts||{}).timeoutMs);
  const sample = async (prompt, opts) => { const r = await ask(prompt, opts, "text"); return {text: r.text||""}; };
  sample.json = async (prompt, opts) => { const r = await ask(prompt, opts, "json"); return r.json; };
  sample.limits = async () => ({images:false});
  return sample;
}
async function initCaps(){
  if (window.MMWL?.connected) S.sample = makeSample();
  S.photos = !!window.MMWL?.photos;
  S.db = window.MMWL?.portfolio ? pfStore() : null;
  S.dl = {save: async ({filename, data}) => { const u = URL.createObjectURL(data); const a = document.createElement("a"); a.href = u; a.download = filename; document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(u), 8000); }};
}
// Portfolio entries are saved on the website, one list per child (log, samples, checkpoints).
function pfStore(){
  const col = (kid, name) => ({
    doc: id => ({
      set: data => API.req("POST", "/children/"+kid+"/portfolio", {col:name, id, data}),
      update: data => API.req("POST", "/children/"+kid+"/portfolio", {col:name, id, data, merge:true}),
    }),
    limit: () => ({ get: async () => { const r = await API.req("GET", "/children/"+kid+"/portfolio?col="+name);
      return {docs: (r.docs||[]).map(d => ({id: d._id, data: () => { const o = Object.assign({}, d); delete o._id; return o; }}))}; } }),
  });
  return {doc: path => ({collection: name => col(String(path).split("/")[1], name)})};
}

// Saves send only what changed, path by path, so two open devices merge instead of overwriting each other.
const synced = {};
const DEEP_KEYS = ["skills","stats","daylog","likesGiven","best","look","unit","badges"];
function diffState(prev, next){
  const sets = [], dels = [];
  const same = (a,b) => JSON.stringify(a)===JSON.stringify(b);
  for (const key of Object.keys(next)){
    const a = prev ? prev[key] : undefined, b = next[key];
    if (same(a,b)) continue;
    if (DEEP_KEYS.includes(key) && a && b && typeof a==="object" && typeof b==="object" && !Array.isArray(a) && !Array.isArray(b)){
      for (const sub of Object.keys(b)) if (!same(a[sub], b[sub])) sets.push([[key, sub], b[sub]]);
      for (const sub of Object.keys(a)) if (!(sub in b)) dels.push([key, sub]);
    } else sets.push([[key], b]);
  }
  if (prev) for (const key of Object.keys(prev)) if (!(key in next)) dels.push([key]);
  return {sets, dels};
}
async function loadKid(id){
  let k = null;
  const r = await API.req("GET", "/children/"+id+"/state");
  if (r?.state && typeof r.state==="object" && !Array.isArray(r.state)) k = r.state;
  synced[id] = k ? JSON.parse(JSON.stringify(k)) : null;
  const info = (MMWL.children||[]).find(c => c.id===id) || {};
  const d = makeKid(id, info);
  if (!k) k = d;
  for (const sid of Object.keys(SKILLS)) if (!k.skills[sid]) k.skills[sid] = d.skills[sid];
  for (const sid of Object.keys(k.skills)) if (!SKILLS[sid]) delete k.skills[sid];
  k.id = id; k.name = info.username || k.name; k.color = info.color || k.color || "green";
  ensureDragon(k);
  if (!k.grade) k.grade = d.grade;
  if (!k.lessonMode) k.lessonMode = "always";
  if (!Array.isArray(k.holidays)) k.holidays = k.xmas===true ? ["christmas"] : [];
  if (typeof k.readBoost !== "number") k.readBoost = 0;
  ensurePortfolio(k);
  if (!k.scaffold) k.scaffold = d.scaffold;
  if (typeof k.lockShop !== "boolean") k.lockShop = true;
  k.pencilFirst = false;
  if (!k.daylog) k.daylog = {};
  if (!k.startDay) k.startDay = dayKey();
  starFade(k);
  S.kids[id] = k;
  if (!synced[id]) await saveKid(k);
  return k;
}
const writing = {};
async function saveKid(k){
  const id = k.id;
  try{ starFade(k); }catch(e){}
  if (writing[id]){ writing[id].dirty = true; return writing[id].p; }
  const run = async () => {
    await Promise.resolve();
    do {
      writing[id].dirty = false;
      const body = JSON.parse(JSON.stringify(k));
      const {sets, dels} = diffState(synced[id], body);
      if (!sets.length && !dels.length) continue;
      try{
        const rr = await API.req("POST", "/children/"+id+"/state", {sets, dels});
        noteAnnounce(rr?.announce);
        synced[id] = body; S.saveErr = false;
      }catch(e){
        console.warn("save failed", e); S.saveErr = true;
        if (!writing[id].retried){ writing[id].retried = true; await new Promise(r => setTimeout(r, 1500)); writing[id].dirty = true; }
      }
    } while (writing[id].dirty);
    delete writing[id];
  };
  writing[id] = {dirty:false}; writing[id].p = run(); return writing[id].p;
}

// ====== Adaptive engine ======
// Daily mix: a grown-up can set, per strand, how many tasks every quest includes (quota) and the most it can include (cap),
// list priority skills that come first, and choose strands that always get a lesson first.
const mixOf = k => k.mix || {};
const capFor = (k, st) => { const c = mixOf(k).cap?.[st]; return c > 0 ? c : 2; };
function pickSkills(k, n, forDay, popt){
  const today = dayKey(), weak = weakSkills(k), mix = mixOf(k);
  const restingSeason = (id, s) => SKILLS[id]?.season && s?.last && daysBetween(s.last, forDay||today) < 4;
  const due = [...new Set((k.review||[]).filter(r => r.due <= (forDay||today) && k.skills[r.skill]?.on && SKILLS[r.skill] && !SKILLS[r.skill].season).map(r => r.skill))].slice(0, 2);
  let pool = Object.entries(k.skills).filter(([id,s]) => s.on && SKILLS[id] && !SKILLS[id].hidden && !(SKILLS[id].season && !XMAS_ON(k)) && !restingSeason(id, s)).map(([id,s]) => {
    const days = s.last ? Math.min(10, daysBetween(s.last, today)) : 10;
    let w = (s.focus ? 2.2 : 1) * (1.6 - (s.n ? s.acc : 0.6)) * (1 + days/5);
    if (!s.n) w *= 1.4;
    if (s.reteach) w *= 2.2;
    if (SKILLS[id].season) w *= 2.5;
    if (s.last && daysBetween(s.last, forDay||today) <= 1) w *= 0.2; // practiced today or yesterday
    if (weak.includes(id)) w *= 2.5;
    return {id, w};
  });
  const chosen = [], perStrand = {};
  if (popt?.writeTaken) perStrand.write = popt.writeTaken; // the weekly writing project already fills a writing slot
  const under = id => (perStrand[SKILLS[id].strand]||0) < capFor(k, SKILLS[id].strand);
  const take = id => { chosen.push(id); perStrand[SKILLS[id].strand] = (perStrand[SKILLS[id].strand]||0)+1; pool = pool.filter(p => p.id !== id); };
  const weighted = cands => { let r = Math.random() * cands.reduce((a,p)=>a+p.w,0), pick = cands[0]; for (const c of cands){ r -= c.w; if (r <= 0){ pick = c; break; } } return pick; };
  for (const id of due) if (chosen.length < n && under(id)) take(id);
  // priority skills first (the two least recently practiced each quest)
  const pri = (mix.priority||[]).filter(id => pool.some(p => p.id===id)).sort((a,b) => (k.skills[a].last||"").localeCompare(k.skills[b].last||"")).slice(0, 2);
  for (const id of pri) if (chosen.length < n && under(id)) take(id);
  // then each strand's quota
  for (const [st, q] of Object.entries(mix.quota||{})){
    while (chosen.length < n && (perStrand[st]||0) < Math.min(q, capFor(k, st))){
      const cands = pool.filter(p => SKILLS[p.id].strand===st); if (!cands.length) break;
      take(weighted(cands).id);
    }
  }
  while (chosen.length < n && pool.length){
    let cands = pool.filter(p => under(p.id));
    if (!cands.length) cands = pool.filter(p => !(mix.cap?.[SKILLS[p.id].strand] > 0)); // only go over the default limit, never a grown-up's cap
    if (!cands.length) break;
    take(weighted(cands).id);
  }
  if (k.pencilFirst && !chosen.some(id => SKILLS[id].strand==="paper")){
    const paper = Object.entries(k.skills).filter(([id,s]) => s.on && SKILLS[id]?.strand==="paper").map(([id])=>id);
    if (paper.length) chosen[chosen.length-1] = paper[Math.floor(Math.random()*paper.length)];
  }
  const order = STRANDS.map(s=>s.id);
  return chosen.sort((a,b) => order.indexOf(SKILLS[a].strand) - order.indexOf(SKILLS[b].strand));
}
function applyResult(k, skill, score){
  const s = k.skills[skill]; if (!s) return 0;
  const before = s.level;
  const step = s.n < 3 ? 0.4 : s.n < 8 ? 0.25 : 0.15;
  if (score >= 0.85) s.level += step; else if (score >= 0.6) s.level += step*0.25; else if (score < 0.5) s.level -= step;
  s.hot = score >= 0.9 ? (s.hot||0)+1 : 0;
  if (s.hot >= 3){ s.level += 1; s.hot = 0; s.jumped = dayKey(); }
  s.level = clamp(Math.round(s.level*100)/100, 1, 12);
  s.acc = s.n ? Math.round((0.7*s.acc + 0.3*score)*100)/100 : score;
  s.n += 1; s.last = dayKey();
  return s.level - before;
}
const starsFor = s => s >= 0.85 ? 3 : s >= 0.6 ? 2 : 1;

// ====== Prompts ======
const TYPE_SHAPES = `mc: {"type":"mc","skill":ID,"title":"short fun title","passage":"optional text, \\n\\n between paragraphs","question":"...","choices":["4 options"],"answer":INDEX_0_TO_3,"hint":"a nudge that does not give it away","why":"1 to 3 sentence explanation shown after answering","evidence":{"question":"Which sentence from the passage best supports your answer to Part A?","choices":["4 sentences copied word for word from the passage"],"answer":INDEX_0_TO_3}}  (evidence ONLY when the task line asks for a Part B)
open: {"type":"open","skill":ID,"title":"...","passage":"optional","prompt":"what to write","lookFor":["2 to 4 short, kid-readable things a strong answer does"],"example":"a strong sample answer at their level"}
fix: {"type":"fix","skill":ID,"title":"...","instructions":"1 or 2 short sentences saying what kind of mistakes to fix and how many. The child fixes the sentence right in a box on screen, so never tell them to write, rewrite or copy it","sentence":"text WITH the errors","answer":"the one fully corrected version","why":"what was fixed and the rule"}
dictation: {"type":"dictation","skill":ID,"title":"...","pattern":"the spelling focus in kid words","teach":"1 to 2 sentence mini lesson on how the sound maps to the spelling","words":[{"word":"...","sentence":"natural sentence using it","graphemes":["chunks","that","map","to","sounds"]}]}  (6 to 8 words)
org: {"type":"org","skill":ID,"title":"...","passage":"optional original facts they can use","prompt":"the topic and the job","paragraphs":[{"name":"Introduction","slots":[{"label":"Topic sentence","hint":"one short tip on what this sentence does","starter":"optional sentence opener"}]}],"example":"a strong sample answer at their level"}
LESSON (add as "lesson" on a task when the task line says INCLUDE a lesson object): {"title":"a kid question like When do we use quotation marks?","rule":"1 to 3 short sentences that TEACH the exact rule or strategy the task needs, said directly in words a child this age already knows. Teach only this one idea: do not bring in other grammar words (like adverb, noun or pronoun) the task does not ask about, and do not explain what something is not","examples":[{"text":"an example sentence with the key marks or words wrapped in curly braces, like Maya said{,} {\"}Can I feed the hens?{\"}","note":"one short line saying what to notice"}],"check":{"q":"a quick practice question on the same rule","choices":["2 or 3 short options"],"answer":INDEX,"why":"one sentence"}}  (2 or 3 examples)`;

const READ_STRANDS_BOOST = (strand, id) => strand==="read" || strand==="deep" || strand==="trick" || (strand==="std" && id!=="std.cursive" && id!=="std.expository");
function genPrompt(k, skillIds){
  const recent = (k.recent||[]).slice(0,15).map(r => r.title ? (r.topic ? `${r.title} (${r.topic})` : r.title) : "").filter(Boolean).join("; ");
  const lines = skillIds.map((id,i) => {
    const s = SKILLS[id], st = k.skills[id];
    const g = s.strand==="std" ? stdGradeFor(k, id) : null;
    const bm = g ? (k.stdSet==="fl" ? ` Florida B.E.S.T. benchmark ELA.${g}.${SKILL_STD[id]} (grade ${g}): "${BEST[SKILL_STD[id]][g]}" The task must practice exactly this benchmark at grade ${g} difficulty.` : ` Grade ${g} goal: "${BEST[SKILL_STD[id]][g]}" The task must practice exactly this goal at grade ${g} difficulty.`) : "";
    const miss = st.reteach && st.lastMiss ? ` They recently missed this: ${st.lastMiss} Aim the lesson and the task right at that.` : "";
    const lesson = (wantsLesson(k, id) ? " INCLUDE a lesson object for this task." : "") + miss;
    const boost = READ_STRANDS_BOOST(s.strand, id) ? (k.readBoost||0) : 0;
    const isRead = READ_STRANDS_BOOST(s.strand, id) && id!=="std.research";
    let types = s.types.slice(), extra = "";
    if (isRead && st.level >= 7 && types.includes("open") && Math.random() < 0.5){ types = ["open"]; extra += " Use type open this time: a short written response of 2 to 4 sentences about the passage that must use evidence from it; lookFor names the answer, the evidence and the explanation. Passage 300 to 500 words."; }
    else if (isRead && st.level >= 4 && types.includes("mc")) extra += ` If you use type mc, ADD a Part B "evidence" object.${st.level >= 7 ? " Passage 300 to 500 words with layered ideas." : ""}`;
    const boxWrite = (s.strand==="write" && id!=="write.sentences") || ["std.expository","std.summarize","std.research"].includes(id);
    if (k.scaffold==="boxes" && !boxWrite && s.types.includes("open") && !(st.n >= 4 && st.acc >= 0.8)){ types = types.includes("open") ? types.concat("org") : types; extra += " If this task asks them to write more than 2 sentences, it MUST be type org with sentence boxes (a kid label, a hint and a starter in each box) instead of one big open box."; }
    if (boxWrite && k.scaffold==="boxes" && !(st.n >= 4 && st.acc >= 0.8)){ types = ["org"]; extra += " ORGANIZER: use type org even though this is not an essay, because boxes help this writer. Give 1 to 3 short paragraphs with 3 to 6 sentence boxes in all, sized for their level. Every box gets a kid label naming the sentence's job, a one line hint, and a starter (a sentence opener they finish) in most boxes. For a letter, the first box starter is the greeting (like Dear Santa,) and the last box is the closing and their name. For a story use paragraphs like Beginning, Middle and End."; }
    if (s.strand==="gram" && (s.types||[]).includes("fix") && (k.skills[id]?.level||k.grade||4) >= 4 && Math.random() < 0.3) extra += ` PARAGRAPH HUNT: if you make this a "fix" task, make "sentence" a short paragraph of 3 to 4 sentences (40 to 70 words) about something they like, with 5 to 7 planted mistakes of the kinds in this skill, and "answer" the fully corrected paragraph. Say in the instructions how many mistakes to hunt for.`;
    if (s.strand==="write" && !s.season && id!=="write.sentences" && Math.random() < 0.4) extra += ` READ THEN WRITE: put an original passage of 150 to 300 words in "passage" at about level ${Math.round((k.grade||4) + (k.readBoost||0))}, and make the writing respond to it (explain something from it, or give an opinion backed by details from it). The lookFor or the boxes must ask for at least one detail from the passage.`;
    const rv = (k.review||[]).find(r => r.skill===id && r.due <= dayKey(new Date(Date.now()+864e5)));
    if (rv) extra += ` REVISIT: a few days ago they missed a task on this skill (${String(rv.what||rv.title).replace(/"/g,"'")}).${st.lastMiss ? " What went wrong: "+st.lastMiss : ""} Make a NEW task with a different text and a different form that checks exactly that same point.`;
    if (isWeak(k, id)) extra += " TOUGH SPOT: this is one of their weakest skills, so keep it clearly at their level and make the task a focused, doable rep of the core move.";
    const bst = boost ? ` READING CHALLENGE: this reader is ahead of their level on reading, so write the passage itself about ${boost} grade level${boost>1?"s":""} harder than the level above (richer vocabulary, longer and more complex sentences, more layered ideas, 20 to 40 percent longer). Keep the question clear and the skill the same; do not make the question itself confusing.` : "";
    return `${i+1}. skill "${id}" (${s.name}) at level ${lvlLabel(st.level)}.${bst} Allowed types: ${types.join(" or ")}. Guidance: ${s.guide}${bm}${lesson}${extra}`;
  }).join("\n");
  return `You are building today's English language arts practice for a homeschooled child, in the spirit of an adaptive, playful math program. All content must be ORIGINAL (never copy or quote published books).

CHILD: ${k.name}, age ${k.age}.
Interests to theme content around when it fits naturally (original content only, no copyrighted characters or text): ${k.interests||"none given"}.
Parent notes: ${k.notes||"none"}.
LEVEL SCALE: 1 to 12, roughly US grade level (3 = 3rd grade, 6 = 6th grade, 9+ = high school). Match each task's difficulty, vocabulary and passage length to ITS level, not their age.
${xmasBlock(k)}
${holidayBlock(k)}
${contentBlock(k)}
${S._genPart ? `QUEST PART: this is part ${S._genPart.i+1} of ${S._genPart.of} of the quest for today; the other parts are written separately, so vary topics and passage styles from part to part.\n` : ""}Recent tasks (title and what they were about): ${recent||"none"}.
VARIETY: never reuse a recent topic, scenario, setting, character or passage from that list, even under a new title (if yesterday was about heat and states of matter, today is not). For science and social studies, teach the NEXT part of the unit, not the same idea again.

Make exactly ${skillIds.length} tasks, in this order:
${lines}

JSON SHAPES (ID is the skill id string):
${TYPE_SHAPES}

RULES:
- Every mc has exactly one defensibly correct answer. Check it twice. Make every wrong choice tempting: each one is partly true, true of a different part of the passage, a too narrow or too broad version of the answer, or what a quick skimmer would pick. Never write a wrong choice that the title, a heading or one obvious word rules out at a glance, and keep all choices about the same length and detail so the right one does not stand out. The higher the level, the closer the best wrong choice should be.
- Part B evidence: its choices are exact sentences copied from the passage. Exactly one best proves the correct Part A answer; the others are real sentences from nearby or on the same topic.
- Passages: interesting and original, about 80 to 350 words scaled to the level (300 to 500 from level 7 up).
- PASSAGE FORMAT: passages are shown as a real page. For informational text use these markers, each on its own line: "# Title", "## Section heading", "[photo] the exact name of the Wikipedia article whose main picture fits" (for example "Red fox", "Grand Canyon", "Harriet Tubman", "Boston Tea Party"; use it for real animals, plants, places, landforms, foods, objects, famous people and events) or "[diagram] what the diagram shows" (only for a labeled diagram or chart you describe in words), either one followed by "[caption] the caption" on the very next line, "[sidebar: Tip!] sidebar text", "[timeline] 1850 first event | 1900 next event", and "- " for list items. Wrap key or glossary words in **double asterisks** to make them bold. Put a blank line between paragraphs. Stories just use paragraphs (a "# Title" is fine). Never write labels like Heading: or Bold word:, and never put markers in questions or choices; in questions refer to features by name (the sidebar, the caption under the picture, the heading The Solution).
- DETAIL BOXES: every org task has at least one box per body paragraph (or per story event) whose label starts with "Detail:" (for example "Detail: what it looked like"), and its hint is ONE specific question that pulls out a vivid, concrete detail (for example "What color was the shell, and how big was it?"). Never a vague hint like "add a detail".
- Keep each open or paper task to ONE clear job, or at most two parts. If there are two parts, put them on separate lines starting "1." and "2." so they can see both, and make lookFor match them. lookFor items are shown to them as a checklist, so they describe the moves without giving away the answer: never quote the passage, name the correct choice, or include the specific facts, names or numbers they are supposed to find (write "Picks a sentence with facts or numbers", not "Picks the 42 families or 200 pounds").
- Spelling is Science of Reading aligned: one pattern per list, sound to spelling mapping. graphemes must join exactly to spell the word. Never tracing or rainbow writing.
- Kid-facing text is warm, clear and plain. Talk to them as "you". No em dashes.
- Lessons are explicit direct instruction (I show you, then we try one together) BEFORE they work alone. Teach the one rule the task tests, in words their age understands, with examples at their level. For punctuation, show exactly where the mark goes and why. For spelling, explain the sound to spelling link. For reading skills, teach the strategy step by step. The lesson must never give away the task's answer.
- Food and kitchen tasks: talk about what foods do for your body (carbs for energy, protein for growing and staying full, fiber for digestion and steady energy) and about balance across the day. Treats are fun and fine, best on days with plenty of healthy food and movement. Never call foods bad or junk, and never mention weight, calories, dieting or body size.
- Media literacy topics stay everyday and age appropriate (ads, games, school, friends, online posts, invented headlines). Nothing frightening, no real politicians or parties.
Reply with only a JSON array of the ${skillIds.length} task objects.`;
}

const lessonFirst = (k, sid) => (mixOf(k).lessonFirst||[]).includes(SKILLS[sid]?.strand);
function wantsLesson(k, sid){
  const m = k.lessonMode || "always", s = k.skills[sid] || {};
  if (lessonFirst(k, sid)) return true;
  if (m === "off") return false;
  if (s.reteach || isWeak(k, sid)) return true;
  if (m === "always") return true;
  return !s.n || s.n < 2 || s.acc < 0.6;
}
const hl = s => esc(s).replace(/\{([^{}]+)\}/g, '<mark>$1</mark>');
const LESSON_RELEASE = Date.parse("2026-12-10T19:30:00Z");
function validItem(it){
  if (!it || typeof it !== "object" || !SKILLS[it.skill]) return false;
  if (it.lesson && (typeof it.lesson !== "object" || !it.lesson.rule)) delete it.lesson;
  if (it.lesson?.check){ const ch = it.lesson.check; if (!Array.isArray(ch.choices) || !Number.isInteger(ch.answer) || ch.answer<0 || ch.answer>=ch.choices.length) delete it.lesson.check; }
  if (it.evidence && !(it.passage && Array.isArray(it.evidence.choices) && it.evidence.choices.length>=2 && Number.isInteger(it.evidence.answer) && it.evidence.answer>=0 && it.evidence.answer<it.evidence.choices.length)) delete it.evidence;
  if (it.type==="mc") return Array.isArray(it.choices) && it.choices.length>=2 && Number.isInteger(it.answer) && it.answer>=0 && it.answer<it.choices.length && it.question;
  if (it.type==="open") return !!it.prompt;
  if (it.type==="fix") return !!it.sentence && !!it.answer;
  if (it.type==="dictation") return Array.isArray(it.words) && it.words.length>0 && it.words.every(w=>w && w.word);
  if (it.type==="paper") return false; // no paper tasks on the website
  if (it.type==="org") return !!it.prompt && Array.isArray(it.paragraphs) && it.paragraphs.length>0 && it.paragraphs.length<=6 && it.paragraphs.every(p=>p && p.name && Array.isArray(p.slots) && p.slots.length>0 && p.slots.every(x=>x && x.label));
  return false;
}
function starterFor(k, n){
  const seen = new Set([...(k.starterSeen||[]), ...(k.recent||[]).map(r => r.title)]);
  const fresh = STARTER.filter(it => !seen.has(it.title));
  const ok = fresh.filter(it => k.skills[it.skill]?.on);
  const pool = (ok.length >= 3 ? ok : fresh).slice().sort(()=>Math.random()-.5);
  if (!pool.length) throw {code:"no_starter"};
  return pool.slice(0, n).map(it => Object.assign(JSON.parse(JSON.stringify(it)), {_starter:true}));
}

async function generateSession(k, onProgress, forDay){
  const n = k.perSession || 6;
  const proj = !!S.sample && n >= 3 && projEligible(k, forDay||dayKey());
  const ids = pickSkills(k, proj ? n-1 : n, forDay, {writeTaken: proj ? 1 : 0});
  if (!S.sample) return {items: starterFor(k, n), starter:true};
  // Built 2 tasks at a time, 3 batches at once. Each batch has a 2 minute limit and up to 3 tries,
  // waiting a little first when the AI service says it is busy. Progress counts tasks that are really finished.
  const groups = []; for (let i = 0; i < ids.length; i += 2) groups.push(ids.slice(i, i+2));
  const prompts = groups.map((g, i) => { S._genPart = {i, of: groups.length}; const p = genPrompt(k, g); S._genPart = null; return p; });
  const results = new Array(groups.length).fill(null); let made = 0, firstErr = null;
  onProgress && onProgress(0, ids.length);
  const BUSY = ["rate_limited","http_502","http_503","http_504","http_529","timeout","network","invalid_json"];
  async function runBatch(i){
    for (let attempt = 0; attempt < 3; attempt++){
      try{
        const out = await S.sample.json(prompts[i], {cache:false, timeoutMs:120000});
        const got = (Array.isArray(out) ? out : (out?.tasks||[])).filter(validItem);
        if (!got.length) throw {code:"invalid_json"};
        results[i] = got; made += got.length; onProgress && onProgress(Math.min(made, ids.length), ids.length); return;
      }catch(e){
        firstErr = firstErr || e;
        if (["daily_limit","logged_out","mmwl_no_key"].includes(e?.code)) return;
        if (attempt < 2 && BUSY.includes(e?.code)) await new Promise(r => setTimeout(r, (e?.code==="rate_limited"||e?.code==="http_529" ? 8000 : 3000) * (attempt+1) + Math.random()*1500));
      }
    }
  }
  let next = 0;
  await Promise.all(Array.from({length: Math.min(3, groups.length)}, async () => { while (next < groups.length){ const i = next++; await runBatch(i); } }));
  let items = results.filter(Boolean).flat();
  if (!items.length) throw (firstErr || {code:"invalid_json"});
  onProgress && onProgress(ids.length, ids.length);
  items = items.map(it => it.type==="mc" ? shuffleMC(it) : it);
  const revs = new Set((k.review||[]).filter(r => r.due <= (forDay||dayKey())).map(r => r.skill));
  items.forEach(it => { if (revs.has(it.skill)){ it._rev = true; revs.delete(it.skill); } });
  if (proj){ const at = items.findIndex(it => SKILLS[it.skill]?.strand==="paper"); items.splice(at < 0 ? items.length : at, 0, {type:"proj", skill:"write.project", title:"Weekly writing project"}); }
  return {items, starter:false};
}


// ====== Badges, Dragon Gram, Best Work ======
const BADGE_DEFS = [
  ["th1","thoughtful",1,"Thoughtful Writer","✍️","#8f5bff","Wrote something I'm really proud of.","Write a long, thoughtful answer"],
  ["th5","thoughtful",5,"Deep Thinker","🧠","#6a4bd8","Five thoughtful answers and counting.","Earn 5 Thoughtful Writer stars"],
  ["th15","thoughtful",15,"Dragon Scholar","🦉","#4b3aa8","Fifteen thoughtful answers. I'm a scholar now.","Earn 15 Thoughtful Writer stars"],
  ["pf1","perfect",1,"Gold Star Writer","🌟","#f0a500","Three stars on my writing!","Get 3 stars on a writing task"],
  ["pf5","perfect",5,"Writing Wizard","🪄","#d9822b","Five perfect pieces. Magic.","Get 3 stars on 5 writing tasks"],
  ["tg1","tough",1,"Tough Spot Tamer","💪","#e23d55","I beat one of my tough spots.","Do great on a tough spot skill"],
  ["tg5","tough",5,"Unstoppable","🛡️","#b82a42","Five tough spots tamed.","Do great on 5 tough spot tasks"],
  ["lv1","levels",1,"Level Up!","🚀","#3d8bff","I leveled up!","Level up a skill"],
  ["lv5","levels",5,"Rocket Reader","🌠","#2a6fd6","Five level ups. Zoom!","Level up 5 times"],
  ["cb1","revised",1,"Comeback Kid","🔁","#00b5c8","I fixed it and made it better.","Fix and resend a task and improve your score"],
  ["cb5","revised",5,"Revision Pro","✨","#0a8f9f","Five revisions that got better.","Improve 5 revisions"],
  ["pr5","proof",5,"Proofreader","🔍","#22b06b","I check my work like a pro.","Finish 5 long writing tasks with the check-your-work steps"],
  ["gs1","redo",1,"Good Sport","😄","#ff8fb1","Made it real after a silly one.","Turn a silly answer into a real try"],
  ["fd3","fullDays",3,"Quest Finisher","✅","#16a34a","Finished my whole quest 3 days.","Finish every task in a day, 3 times"],
  ["fd10","fullDays",10,"Quest Champion","🏆","#d38a00","Ten full quests finished!","Finish every task in a day, 10 times"],
  ["st3","streak",3,"3 Day Streak","🔥","#ff6b3d","Three days in a row.","Practice 3 days in a row"],
  ["st7","streak",7,"Week Warrior","⚡","#f0a500","A whole week in a row!","Practice 7 days in a row"],
  ["st14","streak",14,"Streak Legend","👑","#8f5bff","Two weeks in a row. Legend.","Practice 14 days in a row"],
  ["sa1","santa",1,"Santa's Pen Pal","🎅","#c0283f","Wrote my letter to Santa.","Write a letter to Santa"],
  ["pa1","published",1,"Published Author","📚","#397e83","I published my own writing!","Finish and publish a weekly writing project"],
  ["bw1","best",1,"Showcase Star","🖼️","#ff4f7b","Picked my best work of the week.","Pick your Best Work of the week"],
].map(([id,stat,at,name,icon,color,cap,hint])=>({id,stat,at,name,icon,color,cap,hint}));
const BADGE = Object.fromEntries(BADGE_DEFS.map(b=>[b.id,b]));
const GRAM_BGS = ["sky","sunset","forest","cave","night","snow","beach"];
const bump = (k, stat, n=1) => { k.stats = k.stats || {}; k.stats[stat] = (k.stats[stat]||0) + n; };
function checkBadges(k){
  k.stats = k.stats || {}; k.badges = k.badges || {}; k.album = k.album || [];
  k.stats.fullDays = Object.values(k.daylog||{}).filter(d => d.goal>0 && d.done>=d.goal).length;
  k.stats.streak = Math.max(k.stats.streak||0, k.streak||0);
  const out = [];
  for (const b of BADGE_DEFS){
    if (k.badges[b.id] || (k.stats[b.stat]||0) < b.at) continue;
    k.badges[b.id] = {day: dayKey()};
    k.album.unshift({id: Date.now()+out.length, day: dayKey(), badge: b.id, bg: GRAM_BGS[(k.album.length*3 + out.length) % GRAM_BGS.length], cap: b.cap, liked:false});
    out.push(b);
  }
  k.album = k.album.slice(0,80);
  return out;
}
const medal = (b, big) => `<span class="bmedal ${big?"big":""}" style="--bc:${b.color}" aria-hidden="true">${b.icon}</span>`;
const badgeChip = b => `<span class="bchip">${medal(b)}<span>${esc(b.name)}</span></span>`;
const gramHandle = k => "@" + ((k.petName||(k.name+" dragon")).toLowerCase().replace(/[^a-z0-9]+/g,"_").replace(/^_+|_+$/g,"") || "my_dragon");
function rewardBlock(){
  let h = "";
  if (RT.thoughtful) h += `<div class="note good"><strong>Thoughtful Writer bonus: +1 star</strong>${esc(RT.feedback?.thoughtWhy||"You put real thought into this.")}</div>`;
  if (RT.redoUsed && RT.finished && RT.score >= 0.6) h += `<div class="note good"><strong>Good sport!</strong>You made it real. Thank you.</div>`;
  if (RT.newBadges?.length) h += `<div class="note k"><strong>New badge${RT.newBadges.length>1?"s":""}!</strong><div class="badgerow">${RT.newBadges.map(badgeChip).join("")}</div><div style="margin-top:8px"><button class="btn soft" data-act="gram">See my Dragon Gram</button></div></div>`;
  return h;
}
function viewGram(){
  const me = S.kid, vis = !!(S.gramOf && S.sis), k = vis ? S.sis : me, sis = S.sis;
  setKidTheme(me.id); ensureDragon(k); if (!vis) checkBadges(k);
  const posts = k.album||[], got = BADGE_DEFS.filter(b=>k.badges[b.id]).length;
  const shelf = BADGE_DEFS.filter(b => (b.id!=="sa1" || k.xmas===true || k.badges?.[b.id]) && (!vis || k.badges?.[b.id])).map(b => { const on = !!k.badges[b.id]; return `<div class="bitem ${on?"":"locked"}" title="${esc(b.hint)}">${medal(b)}<span>${on?esc(b.name):"???"}</span>${on?"":`<small>${esc(b.hint)}</small>`}</div>`; }).join("");
  const feed = posts.map(po => { if (po.pub) return pubPost(k, po, vis, me, sis); const b = BADGE[po.badge]; if (!b) return "";
    return `<article class="post"><div class="phead"><span class="pav">${dragonSVG(k.look,40)}</span><b>${esc(gramHandle(k))}</b><span class="muted small">${esc(fmtDay(po.day))}</span></div>
    <div class="pic">${dragonSVG(Object.assign({}, k.look, {bg:po.bg}), 480)}<span class="psp">✨</span><span class="pmed">${medal(b,true)}</span><span class="prib" style="--bc:${b.color}">${esc(b.name)}</span></div>
    <div class="pact">${vis ? (()=>{ const on = !!me.likesGiven?.[k.id]?.includes(po.id); return `<button class="heart ${on?"on":""}" data-act="sisterlike" data-id="${po.id}" aria-label="Like">${on?"♥":"♡"}</button>`; })()
      : `<button class="heart ${po.liked?"on":""}" data-act="gramlike" data-id="${po.id}" aria-label="Like">${po.liked?"♥":"♡"}</button>${sis?.likesGiven?.[me.id]?.includes(po.id) ? `<span class="small" style="font-weight:800">${esc(sis.name)} liked this</span>` : ""}`}</div>
    <p class="pcap"><b>${esc(gramHandle(k))}</b> ${esc(po.cap)} <span class="muted">#${esc(b.name.toLowerCase().replace(/[^a-z0-9]+/g,""))}</span></p></article>`; }).join("");
  return `${topbar(`<button class="iconbtn xbtn" data-act="${vis?"gram":"kidhome"}" aria-label="Back">${XICON}</button>`)}
  <div class="stack">${vis ? `<div class="note k"><strong>You're visiting ${esc(k.name)}'s Dragon Gram.</strong>Tap the heart to cheer them on.</div>` : ""}<div class="card gramhead"><span class="pav big">${dragonSVG(k.look,84)}</span><div><h2>${esc(gramHandle(k))}</h2><div class="pillrow"><span class="pill"><b>${posts.length}</b> posts</span><span class="pill"><b>${got}</b> of ${BADGE_DEFS.length} badges</span></div></div></div>
  <div class="card"><h3>${vis?esc(k.name)+"'s badges":"My badges"}</h3><div class="bshelf" style="margin-top:12px">${shelf}</div></div>
  ${!vis ? `<div class="row">${(window.MMWL?.children||[]).filter(c => c.id!==me.id).map(c => `<button class="btn soft" data-act="gramvisit" data-id="${c.id}">Visit ${esc(c.username)}'s Dragon Gram</button>`).join("")}</div>` : ""}<h2>Dragon Gram</h2>${feed || `<div class="card"><p>${vis?"No posts here yet.":"No posts yet. Earn a badge and your dragon takes a selfie to post here."}</p></div>`}</div>`;
}
function bestCandidates(k){
  const t = dayKey();
  return (k.recent||[]).filter(r => ["open","org"].includes(r.type) && String(r.response||"").trim().length > 30 && daysBetween(r.day, t) <= 6);
}
function viewBest(){
  const k = S.kid; setKidTheme(k.id); const list = bestCandidates(k);
  return `${topbar(`<button class="iconbtn xbtn" data-act="kidhome" aria-label="Back">${XICON}</button>`)}
  <div class="stack"><div class="card"><h2>Pick your Best Work</h2><p class="muted">Choose the piece from this week that you are proudest of. Your grown-up will read it and write you a note.</p></div>
  ${list.map(r => `<div class="card"><div class="spread"><h3>${esc(r.title||SKILLS[r.skill]?.name||"Writing")}</h3><span class="muted small">${esc(fmtDay(r.day))}</span></div><p class="small" style="white-space:pre-wrap; margin:8px 0">${esc(String(r.response).slice(0,500))}${String(r.response).length>500?"...":""}</p><button class="btn soft" data-act="bestpick" data-id="${r.id}">This is my best</button></div>`).join("") || `<div class="card"><p>Finish a few writing tasks this week, then come back and pick your favorite.</p></div>`}</div>`;
}
function bestWorkHTML(k){
  const b = k.best || {}, keys = Object.keys(b).sort().reverse().slice(0,4);
  if (!keys.length) return `<div class="note k"><strong>Best Work picks</strong>${esc(k.name)} has not picked a Best Work yet. Each week they can choose their proudest piece and you can write back to them here.</div>`;
  return `<div class="note k"><strong>Best Work picks</strong>${keys.map(wk => { const w = b[wk]; return `<div class="card" style="margin-top:10px"><div class="spread"><b>${esc(w.title||"Writing")}</b><span class="muted small">Week of ${esc(fmtDay(wk))}</span></div><p class="small" style="white-space:pre-wrap; margin:8px 0">${esc(w.response||"")}</p>
    <label class="small" for="bw-${wk}"><b>Your note to ${esc(k.name)}</b></label><textarea id="bw-${wk}" rows="2" class="grow" placeholder="Tell them what you loved about it">${esc(w.reply||"")}</textarea>
    <div class="row" style="margin-top:6px"><button class="btn soft" data-act="bwreply" data-wk="${wk}">${w.reply?"Update note":"Send note"}</button>${w.reply?`<span class="muted small">Sent ${esc(fmtDay(w.replyDay))}</span>`:""}</div></div>`; }).join("")}</div>`;
}

async function gradeOpen(k, it, response, photo, gopts){
  const s = k.skills[it.skill];
  const pencil = k.pencilFirst;
  const prompt = `You are a warm, sharp reading and writing coach giving feedback to ${k.name}, age ${k.age}, who is working at about level ${lvlLabel(s?.level||k.age-5)} (roughly a US grade level).
SKILL: ${SKILLS[it.skill]?.name}.
${it.passage ? "PASSAGE:\n"+it.passage+"\n" : ""}${it.text ? "TEXT:\n"+it.text+"\n" : ""}TASK: ${it.prompt || it.instructions}
${it.lookFor?.length ? "A strong answer: "+it.lookFor.join("; ") : ""}${it.checklist?.length ? "Checklist: "+it.checklist.join("; ") : ""}
${it.example ? "Example of a strong answer: "+it.example : ""}
${photo ? "Their work is handwritten in the attached photo. Read it carefully first and put what you read in transcript." : "HER ANSWER:\n\"\"\"\n"+response+"\n\"\"\""}
${photo && pencil ? "Also give one kind, specific handwriting tip (letter size, spacing, sitting on the line, letter formation) in handwriting." : ""}
Score 0 to 3: 3 = does everything a strong answer does for their level, 2 = most of it, 1 = a real attempt that misses key parts, 0 = blank or off task. Judge against their level, not an adult's.
${isWritingItem(it) ? `DETAILS: if their details are thin (general words like good, fun, nice, cool or stuff, or no specific example, fact, number, color, sound, action or feeling where the task needs one), the score is at most 2. Then copy, word for word, the one sentence from their writing that most needs a detail into "thinSentence", and make tryThis tell them exactly what kind of detail to add to that sentence. When the details are strong, thinSentence is "".
` : ""}${gopts?.points && it.lookFor?.length ? `POINTS: also score each "strong answer" point from 0 to 4 for grade ${k.grade||3} (0 missing, 1 a start, 2 partly there, 3 mostly there, 4 fully done) in "points", in the same order: ${JSON.stringify(it.lookFor)}.
` : ""}Speak to them directly as "you", in short plain sentences right for their age. Quote their own words in glow. Be specific, kind and honest. No gushing, no em dashes.
EFFORT FLAGS. "silly" is true ONLY when their answer is clearly a joke or not a real try on purpose (potty humor, random words, a silly name signed on a letter, off topic on purpose). A weak or confused honest attempt is NOT silly. When silly is true give score 0 and make glow a short, warm, light comment. "thoughtful" is true only for real extra effort for their level: longer than needed, specific details or ideas in their own words, and it reads like they cared, not a bare checklist answer. Never true for both. "thoughtWhy" is one short phrase saying what earned it, such as "You used two details from the passage."
Reply with only JSON: {"score":0,"transcript":"","glow":"one specific thing done well","grow":"the one most important next step","tryThis":"a tiny concrete revision to try right now","handwriting":"","silly":false,"thoughtful":false,"thoughtWhy":"","thinSentence":""${gopts?.points && it.lookFor?.length ? ',"points":[{"point":"text of the point","score":0}]' : ""}}`;
  const opts = {cache:false};
  if (photo) opts.images = photo;
  const r = await S.sample.json(prompt, opts);
  r.score = clamp(Number(r.score)||0, 0, 3);
  r.silly = r.silly===true; r.thoughtful = r.thoughtful===true && !r.silly;
  r.thinSentence = isWritingItem(it) && typeof r.thinSentence==="string" ? r.thinSentence.trim().slice(0,300) : "";
  if (r.thinSentence) r.score = Math.min(r.score, 2);
  if (gopts?.points && it.lookFor?.length) r.points = it.lookFor.map((pt,i) => ({point:pt, score: clamp(Math.round(Number((r.points||[])[i]?.score)||0), 0, 4)}));
  else delete r.points;
  return r;
}
const isWritingItem = it => it.type==="org" || it.type==="proj" || (it.type==="open" && SKILLS[it.skill]?.strand==="write");
function localFixScore(it, typed){
  // the words that change between the sentence with errors and the fixed one
  const a = norm(it.sentence).split(" "), b = norm(it.answer).split(" ");
  const m = a.map(()=>Array(b.length+1).fill(0)); m.push(Array(b.length+1).fill(0));
  for(let i=a.length-1;i>=0;i--) for(let j=b.length-1;j>=0;j--) m[i][j] = a[i]===b[j] ? m[i+1][j+1]+1 : Math.max(m[i+1][j], m[i][j+1]);
  const changed = []; let i=0,j=0; while(j<b.length){ if(i<a.length && a[i]===b[j]){ i++; j++; } else if(i<a.length && m[i+1][j]>=m[i][j+1]) i++; else { changed.push(b[j]); j++; } }
  const pool = norm(typed).split(" "); let fixed = 0;
  for (const w of changed){ const k = pool.indexOf(w); if (k>=0){ fixed++; pool.splice(k,1); } }
  const total = Math.max(1, changed.length);
  return {fixed, total, missed:[], score: fixed>=total ? 1 : Math.round(fixed/total*100)/100};
}
async function checkFix(k, it, response){
  const prompt = `A ${k.age} year old was asked to correct a sentence.
Instructions: ${it.instructions}
Sentence with errors: ${it.sentence}
Target correction: ${it.answer}
Their correction: ${response}
Count each separate error in the original (each missing capital, comma, apostrophe, quotation mark, end mark, wrong word or verb form is one error). Count how many of those they fixed correctly. An error they fixed in a different but correct way counts as fixed; a new mistake they added counts as one more missed. Small optional differences (an optional comma) are fine.
Reply with only JSON: {"errors":4,"fixed":3,"missed":["short name of each error they missed, like: capital S in Saturday"],"note":"one short, kind sentence to them: name what they fixed, then the one thing to look for next time"}`;
  return S.sample.json(prompt, {modelTier:"quick", cache:false});
}
function sampleErrText(e){
  const c = e?.code;
  if (c==="rate_limited") return "Daily Quest needs a short break. Try again in a few minutes.";
  if (c==="daily_limit") return "That's all Daily Quest can do today. Come back tomorrow!";
  if (c==="network") return "The internet connection dropped. Check it and try again.";
  if (c==="logged_out") return "You've been logged out. Ask a grown-up to reload the page and log back in.";
  if (c==="not_granted" || c==="sampling_disabled") return "Feedback isn't turned on right now, so a grown-up can check this one.";
  return "Something went wrong. Try again.";
}

const loginLink = () => (MMWL.account || "/my-account/") + ((MMWL.account||"").includes("?") ? "&" : "?") + "dq=1";
// ====== Rendering ======
const kidIds = () => (window.MMWL?.children||[]).map(c => c.id);
const kidColor = id => (S.kids[id]?.color) || ((window.MMWL?.children||[]).find(c=>c.id===id)?.color) || "green";
function setKidTheme(id){ $("#app").dataset.kid = id ? kidColor(id) : "green"; }
function xdecor(){
  const on = XMAS_ON(S.kid), d = document.getElementById("xdecor"); document.body.classList.toggle("xmas", on);
  if (!d || !on || d.dataset.built) return; d.dataset.built = "1";
  const cols = ["#ff5a5f","#ffc23d","#22b06b","#3d8bff","#ff8fb1"];
  const bulbs = Array.from({length:22},(_,i)=>`<i style="--c:${cols[i%5]};--d:${(i*0.37%2).toFixed(2)}s"></i>`).join("");
  const flakes = Array.from({length:26},(_,i)=>{ const l=(i*37+11)%100, sz=6+(i*5)%9, du=9+(i*7)%10, de=-((i*3)%12); return `<b style="left:${l}%;width:${sz}px;height:${sz}px;animation-duration:${du}s;animation-delay:${de}s"></b>`; }).join("");
  d.innerHTML = `<div class="xlights">${bulbs}</div><div class="xsnow">${flakes}</div>`;
}
function render(){
  const y0 = window.scrollY;
  try{ document.getElementById("updslot")?.remove(); }catch(e){}
  xdecor();
  const app = $("#app");
  if (S.view==="consent" || S.view==="onboard") app.innerHTML = viewOnboard();
  else if (S.view==="landing") app.innerHTML = viewLanding();
  else if (S.view==="pin") app.innerHTML = viewPin();
  else if (S.view==="error") app.innerHTML = `${topbar("")}<div class="card stack"><h2>${esc(S.errHead||"Something went wrong")}</h2><p>${esc(S.errText||"")}</p><div>${S.errLogin ? `<a class="btn" href="${esc(loginLink())}">Log back in</a>` : `<a class="btn" href="">Reload</a>`}</div></div>`;
  else if (S.view==="home") app.innerHTML = viewHome();
  else if (S.view==="kid"){ app.innerHTML = viewKid(); const kk = S.kid; if (kk && !kk.current && !kk.next && kk.lastDay===dayKey() && !S.prepping) setTimeout(() => { if (S.kid===kk && !kk.current) prepNext(kk); }, 1500); }
  else if (S.view==="gen") app.innerHTML = viewGen();
  else if (S.view==="task") app.innerHTML = viewTask();
  else if (S.view==="done") app.innerHTML = viewDone();
  else if (S.view==="parent") app.innerHTML = viewParent();
  else if (S.view==="past") app.innerHTML = viewPast();
  else if (S.view==="review") app.innerHTML = viewReview();
  else if (S.view==="dragon") app.innerHTML = viewDragon();
  else if (S.view==="gram") app.innerHTML = viewGram();
  else if (S.view==="best") app.innerHTML = viewBest();
  { const ub = updateBanner(); if (ub){ const tb = app.querySelector(".topbar"); const h = `<div id="updslot">${ub}</div>`; if (tb) tb.insertAdjacentHTML("afterend", h); else app.insertAdjacentHTML("afterbegin", h); } }
  sizeGrow();
  // Stay put when only part of the same screen changed (like Part A to Part B); go to the top on a new screen.
  const rk = [S.view, S.kid?.current?.idx ?? "", (typeof RT==="object" && RT) ? RT.stage||"" : "", S.ptab2||"", S.parentTab||""].join("|");
  if (rk!==S._rk) hush();
  window.scrollTo({top: rk===S._rk ? y0 : 0});
  S._rk = rk;
}
const SOUND_ON = `<svg viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4zm12.5 3a4.5 4.5 0 0 0-2.5-4v8a4.5 4.5 0 0 0 2.5-4z"/></svg>`;
const SOUND_OFF = `<svg viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4zm11.3-.7 1.4-1.4L19 9.2l2.3-2.3 1.4 1.4L20.4 10.6l2.3 2.3-1.4 1.4L19 12l-2.3 2.3-1.4-1.4 2.3-2.3z"/></svg>`;
const XICON = `<svg viewBox="0 0 24 24"><path d="M6.4 4.9 12 10.6l5.6-5.7 1.5 1.5-5.7 5.6 5.7 5.6-1.5 1.5-5.6-5.7-5.6 5.7-1.5-1.5 5.7-5.6-5.7-5.6z"/></svg>`;
const closeBtn = () => `<button class="iconbtn xbtn" data-act="${S.view!=="done" && S.reviewBack==="parent" ? "parent" : "kidhome"}" aria-label="Close and go to my skill map">${XICON}</button>`;
const brand = () => `<div class="brand" aria-label="Daily Quest">${"Daily Quest".split("").map(c=>c===" "?'<b class="sp"></b>':`<b>${c}</b>`).join("")}</div>`;
const topbar = (back) => `<div class="topbar">${brand()}<div class="row">${back||""}<button class="iconbtn" data-act="mute" aria-label="${FX.muted?"Turn sound on":"Turn sound off"}">${FX.muted?SOUND_OFF:SOUND_ON}</button></div></div>`;

function xmasBar(k){
  const n = daysToXmas();
  const head = n<=0 ? "Merry Christmas!" : n===1 ? "1 more sleep until Christmas!" : `${n} more sleeps until Christmas`;
  return `<div class="xmasbar"><div><b>${head}</b><div class="small">Christmas tasks are mixed into your quests this month.</div></div></div>`;
}
function dayStat(k, d){
  const dl = k.daylog?.[d]; if (dl) return dl;
  const rs = (k.recent||[]).filter(r => r.day===d);
  return {done: Math.min(k.perSession||8, rs.length), goal: k.perSession||8, min: rs.reduce((a,r)=>a+(r.min||0),0)};
}
function tasksLeft(k){
  if (k.lastDay===dayKey() && !(k.current && !k.current.bonus)) return 0;
  if (k.current && !k.current.bonus) return k.current.items.length - k.current.idx;
  return Math.max(0, (k.perSession||8) - (k.daylog?.[dayKey()]?.done || 0));
}
function weekDays(){ const mon = new Date(weekKey()+"T12:00"); return [0,1,2,3,4].map(i => { const d = new Date(mon); d.setDate(d.getDate()+i); return d; }); }
const dayShort = d => d.toLocaleDateString(undefined,{weekday:"short"});
function unfinishedWeek(k){
  const t = dayKey();
  return weekDays().filter(d => dayKey(d) < t && (!k.startDay || dayKey(d) >= k.startDay)).map(d => ({d, st: dayStat(k, dayKey(d))})).filter(x => x.st.done < x.st.goal);
}
function parentBanner(){
  const line = id => { const k = S.kids[id]; if (!k) return "";
    const t = dayKey(), st = dayStat(k, t), left = tasksLeft(k), miss = unfinishedWeek(k);
    const todayTxt = left===0 && (st.done || k.lastDay===t) ? `finished today (${st.goal} of ${st.goal})` : `${st.done} of ${st.goal} tasks today`;
    return `<div><b>${esc(k.name)}:</b> ${todayTxt}${st.min ? ` · ${fmtMin(st.min)}` : ""}${miss.length ? `<div class="warnline">Unfinished this week: ${miss.map(x => `${dayShort(x.d)} ${x.st.done ? `${x.st.done} of ${x.st.goal}` : "not started"}`).join(", ")}</div>` : ""}</div>`; };
  return `<div class="pbanner"><div class="label">For grown-ups</div>${kidIds().map(line).join("")}</div>`;
}
function weekReport(k){
  const t = dayKey();
  return `<div class="stack" style="gap:8px"><h3>This week</h3><div class="weekrow">${weekDays().map(d => { const key = dayKey(d), st = dayStat(k, key), fut = key > t;
    const cls = fut ? "" : st.done >= st.goal ? "ok" : key < t ? "miss" : "";
    return `<div class="${cls}"><b>${dayShort(d)}</b><br>${fut ? `<span class="muted">–</span>` : `${st.done} of ${st.goal}`}${!fut && st.min ? `<br><span class="muted small">${fmtMin(st.min)}</span>` : ""}</div>`; }).join("")}</div>
    <p class="muted small">Tasks finished each school day and about how long they took. Orange means the quest was not finished that day.${(k.weak?.ids||[]).length ? ` This week's tough spots (extra practice, short lessons and double stars): ${weakSkills(k).map(id=>esc(SKILLS[id].name)).join(", ")}.` : ""}</p></div>`;
}
function viewHome(){
  setKidTheme(null);
  const today = dayKey();
  const card = id => { const k = S.kids[id]; if (!k) return "";
    const done = k.lastDay===today;
    const inprog = k.current ? `Quest in progress: ${k.current.idx} of ${k.current.items.length}` : done ? "Done for today" : "Today's quest is waiting";
    ensureDragon(k);
    return `<div class="kidcard" data-kid="${kidColor(id)}">
      <button class="mono" data-act="shopfrom" data-id="${id}" aria-label="${esc(k.name)}'s dragon shop"><span class="letter">${esc(k.name[0])}</span><span class="minidragon">${dragonSVG(k.look, 72)}</span><span class="shoptag">Dragon shop</span></button>
      <button class="kidmain" data-act="pick" data-id="${id}">
      <h2>${esc(k.name)}</h2>
      <div class="pillrow"><span class="pill">${STAR} ${starsLeft(k)}</span><span class="pill">${k.streak} day streak</span>${done?`<span class="pill good">Done today</span>`:""}</div>
      <p class="muted small">${inprog}</p></button></div>`; };
  return `${topbar(`<button class="link" data-act="parent">Grown-up dashboard</button>`)}
  <div class="stack">
    <h1>Who's learning today?</h1>
    ${parentBanner()}
    ${S.mode!=="db" ? `<div class="banner">Progress is saving on this device only right now.</div>` : ""}
    ${!S.sample ? `<div class="banner">Daily Quest can't build new quests right now, so these come from a small starter set and writing is self-checked.</div>` : ""}
    ${kidIds().length ? `<div class="kids">${kidIds().map(card).join("")}</div>` : `<div class="card stack"><h2>Welcome to Daily Quest!</h2><p>A grown-up needs to add each child first. Open the grown-up dashboard to add a child and pick their grade. Each child gets a fun game name, so no real names are ever needed.</p><div><button class="btn" data-act="parent">Add a child</button></div></div>`}
  </div>`;
}

function bestCard(k){
  const wk = weekKey(), w = (k.best||{})[wk];
  if (w) return `<div class="note good"><strong>Your Best Work this week: ${esc(w.title||"Writing")}</strong>${w.reply ? `A note from your grown-up: ${esc(w.reply)}` : "Your grown-up will read it and write you a note."}</div>`;
  if (!bestCandidates(k).length) return "";
  const fri = new Date().getDay() >= 4 || new Date().getDay() === 0;
  return `<div class="note k"><strong>${fri ? "It's time to pick your Best Work!" : "Best Work of the week"}</strong>Choose the piece you are proudest of and your grown-up will write back.<div style="margin-top:8px"><button class="btn soft" data-act="bestpage">Pick my best work</button></div></div>`;
}
function viewKid(){
  const k = S.kid; setKidTheme(k.id);
  const today = dayKey(), done = k.lastDay===today;
  const n = k.current ? k.current.items.length : (k.perSession||6);
  let action;
  const left = tasksLeft(k), lockMsg = k.lockShop!==false && isSchoolDay() && left ? ` ${left} task${left>1?"s":""} left, then the dragon shop opens.` : "";
  if (k.current) action = `<p>You're on ${k.current.checkpoint?"checkpoint question":"task"} ${k.current.idx+1} of ${k.current.items.length}.${k.current.bonus?"":lockMsg}</p><div><button class="btn big" data-act="resume">Keep going</button></div>`;
  else if (k.next?.checkpoint) action = `<p>Today is a checkpoint! It shows how much you've grown this year. There are no hints this time, so just take your time and do your best.</p><div><button class="btn big" data-act="start">Start the checkpoint</button></div>`;
  else if (done) action = `<p>Quest complete for today. Nice work.</p><div class="row"><button class="btn big" data-act="start">Bonus round</button></div>`;
  else action = `<p>${n} tasks picked just for you.${lockMsg}</p><div><button class="btn big" data-act="start">Start today's quest</button></div>`;
  const strands = STRANDS.map(st => {
    const rows = Object.entries(k.skills).filter(([id,s]) => s.on && SKILLS[id]?.strand===st.id && (SKILLS[id].season!=="xmas" || XMAS_ON(k)));
    if (!rows.length) return "";
    return `<div class="card strand" style="--sc:${STRAND_COLOR[st.id]}"><h3>${st.name}</h3>${rows.map(([id,s]) => `
      <div class="skill"><span>${esc(SKILLS[id].name)}${isWeak(k,id)?`<span class="tough sm">Tough spot</span>`:""}</span><span class="lvl" title="Level">L${lvlLabel(s.level)}</span>
      <div class="meter"><i style="width:${Math.round(clamp(s.n? s.acc:0,0,1)*100)}%"></i></div></div>`).join("")}</div>`;
  }).join("");
  return `${topbar(`<button class="link" data-act="home">Switch kid</button>`)}
  <div class="stack">
    <div class="hero"><div class="herogrid"><div class="stack" style="gap:14px; min-width:0"><div class="spread"><h1>Hi, ${esc(k.name)}</h1><div class="pillrow"><span class="pill">${STAR} ${starsLeft(k)}</span><span class="pill">${k.streak} day streak</span>${left?`<span class="pill">${left} task${left>1?"s":""} left today</span>`:""}</div></div>${action}</div>
      <button class="herodragon" data-act="shop" aria-label="Dragon shop">${dragonSVG(k.look, 130)}<span>${esc(k.petName||"Dragon shop")}</span></button></div></div>
    ${XMAS_ON(k) ? xmasBar(k) : ""}
    ${fadeNotes(k)}
    ${S.msg ? `<div class="note warn">${esc(S.msg)}</div>` : ""}
    ${bestCard(k)}
    <div class="row">${(k.recent||[]).length ? `<button class="btn ghost" data-act="past">Look back at past tasks</button>` : ""}<button class="btn ghost" data-act="gram">Dragon Gram &middot; ${Object.keys(k.badges||{}).length} badges</button></div>
    <p class="muted small aiwho">Daily Quest uses AI, a computer program, to write your tasks and give feedback on your writing. It is not a person, and it can make mistakes, so if something seems wrong, ask a grown-up.</p>
    <div class="spread"><h2>Your skill map</h2><span class="muted small">L = level. The bar shows how it's going lately.</span></div>
    <div class="strands">${strands}</div>
  </div>`;
}

function viewGen(){
  const g = S.gen || {made:0,total:0};
  return `${topbar()}<div class="center"><div class="spinner"></div><h2>Building your quest</h2>
  <p class="muted" id="gencount" aria-live="polite">${g.total ? `${g.made} of ${g.total} tasks ready` : "Picking the right skills for you"}</p>
  <p class="muted small" style="max-width:420px">Daily Quest is building brand new tasks at your levels. This can take a minute. Next time it will be ready and waiting.</p></div>`;
}

function progressBar(){
  const c = S.kid.current; return `<div class="trail" aria-label="Task ${c.idx+1} of ${c.items.length}">${c.items.map((_,i)=>`<i class="${i<c.idx||(i===c.idx&&RT.finished)?"done":i===c.idx?"now":""}"></i>`).join("")}<span class="goal">${STAR}</span></div>`;
}
function modeToggle(){
  return ""; // website version: answers are always typed (no paper or photo answers)
  return `<div class="modes" role="group" aria-label="How to answer"><button class="${RT.mode==="paper"?"on":""}" data-act="mode" data-v="paper">On paper</button><button class="${RT.mode==="type"?"on":""}" data-act="mode" data-v="type">Type it</button></div>`;
}
function viewTask(){
  const k = S.kid, c = k.current, it = c.items[c.idx];
  const sk = SKILLS[it.skill];
  let body = "";
  if (RT.stage==="lesson") body = lessonCard(it);
  else if (RT.stage==="reteach") body = reteachCard(it);
  else if (it.type==="mc") body = taskMC(it);
  else if (it.type==="fix") body = taskFix(it);
  else if (it.type==="dictation") body = taskDict(it);
  else if (it.type==="open") body = taskOpen(it);
  else if (it.type==="paper") body = taskPaper(it);
  else if (it.type==="org") body = taskOrg(it);
  else if (it.type==="proj") body = taskProj(it);
  return `${topbar(`<button class="link" data-act="kidhome">Pause</button>`)}
  <div class="stack">
    ${progressBar()}
    <div class="taskcard">
    <div class="taskhead"><div class="spread"><span class="label">${esc(sk?.name||"")}${it.type==="proj" ? "" : ` · Level ${lvlLabel(k.skills[it.skill]?.level||1)}`}</span><span class="row">${!c.checkpoint && isWeak(k, it.skill) ? `<span class="tough">Tough spot · double stars</span>` : ""}${S.combo>=2?`<span class="combo">${S.combo} in a row</span>`:""}${RT.mode==="paper"||it.type==="paper"?`<span class="pencil">${PENCIL} Pencil power</span>`:""}</span></div><h2>${esc(it.title||sk?.name)}</h2></div>
    ${it.lesson && RT.stage!=="lesson" && !RT.finished ? `<div><button class="link" data-act="lessonagain">See the lesson again</button></div>` : ""}
    ${body}
    </div>
    ${RT.finished && RT.stage!=="reteach" ? (RT.needReteach && !RT.rtDone
      ? `<div class="note k"><strong>Let's look at this one together</strong>A quick lesson on what tripped you up, then a few practice tries.</div><div class="row"><button class="btn big" data-act="reteach">Learn it again</button></div>`
      : canRevise(it) ? reviseBlock(it)
      : `${RT.revFeedback ? `<div class="card stack"><h3>After your fix</h3>${fbNotes(RT.revFeedback)}</div>` : ""}<div class="row"><button class="btn big" data-act="next">${c.idx+1>=c.items.length?"Finish quest":"Next task"}</button></div>`) : ""}
  </div>`;
}
// ====== Fix and resend ======
const canRevise = it => !!RT.feedback && RT.feedback.score < 3 && ["open","org"].includes(it.type) && !S.kid.current?.checkpoint && !!S.sample && !RT.revDone;
const fbNotes = f => `<div class="fbstars" aria-label="${f.score} of 3 stars">${Array.from({length:3},(_,i)=>STAR.replace('class="star"',`class="star ${i<f.score?"":"off"}"`)).join("")}</div>${f.transcript?`<div class="note k"><strong>What we read</strong>${esc(f.transcript)}</div>`:""}<div class="note good"><strong>What got better</strong>${esc(f.glow)}</div>${f.grow?`<div class="note warn"><strong>Next time</strong>${esc(f.grow)}</div>`:""}`;
function revisePaper(it){ return it.type!=="org" && RT.mode==="paper" && !!RT.sentPhoto; }
function reviseBlock(it){
  const f = RT.feedback, paper = revisePaper(it), cur = RT.revText ?? RT.typed ?? "";
  return `<div class="card revise stack">
    <div class="spread"><h3>Make it even better</h3><span class="pill">${STAR} +1 bonus star</span></div>
    <p class="small muted">Every writer revises. Make this fix before you go on.</p>
    <div class="note k"><strong>Your fix</strong>${esc(f.tryThis || f.grow || "Use the next step above to improve your writing.")}</div>
    ${paper ? `<p class="muted">Fix it on your paper, then snap a new photo.</p>${photoBlock()}`
      : `<p class="muted">Change your writing below, then send it again.</p><textarea id="revin" class="grow lined" rows="4">${esc(cur)}</textarea><div class="convbox" id="revconv">${convHTML(cur)}</div>`}
    ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
    <div class="row"><button class="btn big" data-act="revsend" ${RT.busy?"disabled":""}>${RT.busy?"Reading your fix":"Send my fix"}</button>${(RT.revFails||0)>=2?`<button class="link" data-act="revskip">Skip for now</button>`:""}</div>
  </div>`;
}
async function genReteach(k, it, response){
  const s = k.skills[it.skill] || {};
  const task = [it.passage ? "PASSAGE: "+String(it.passage).slice(0,900) : "", it.instructions||"", it.question||"", it.prompt||"", it.sentence ? "Sentence with errors: "+it.sentence : "", it.text ? "Text: "+it.text : ""].filter(Boolean).join("\n");
  const right = it.type==="mc" ? it.choices[it.answer] : it.type==="fix" ? it.answer : it.type==="dictation" ? it.words.map(w=>w.word).join(", ") : (it.example || (it.lookFor||[]).join("; "));
  const prompt = `You are a patient, skilled teacher reteaching ${k.name}, age ${k.age}, right after they missed a practice task. Teach explicitly: I show you, we try together, you try.
SKILL: ${SKILLS[it.skill]?.name} at level ${lvlLabel(s.level||3)} (about US grade level).
THE TASK:
${task}
A CORRECT ANSWER: ${right}
${it.why ? "WHY: "+it.why : ""}
HER ANSWER: ${String(response||"(blank)").slice(0,800)}
PARENT NOTES: ${k.notes||"none"}
Find the ONE most important thing they misunderstood or missed. If they over applied a rule (like an apostrophe on a plain plural, or quotation marks around words nobody said), teach when NOT to use it with a side by side contrast. If they fixed most things but missed one part, teach a short checking routine they can do every time. If they joined two sentences with only a comma, teach splitting with a period and a capital first, then joining with a comma plus and, but or so.
Reply with only JSON: {"title":"short kid friendly title","whatHappened":"1 or 2 kind sentences naming exactly what they did and what the rule needs, quoting their words","rule":"the rule said simply in a fresh way, 1 to 3 sentences, teaching only this one idea with no other grammar words the task does not ask about","steps":["2 to 4 short steps of a routine they can use every time"],"examples":[{"text":"an example with the key part wrapped in {curly braces}","note":"what to notice"}],"practice":[{"q":"question","choices":["2 or 3 options"],"answer":0,"why":"one sentence"}]}
Give 2 examples (one a contrast if it helps) and exactly 3 practice items, easiest first, all different from the original task, with one clearly correct answer each. Plain words for their age, warm and calm, no gushing, no em dashes, and never say they failed.`;
  const r = await S.sample.json(prompt, {cache:false});
  r.practice = (r.practice||[]).filter(p => p && p.q && Array.isArray(p.choices) && p.choices.length>=2 && Number.isInteger(p.answer) && p.answer>=0 && p.answer<p.choices.length).slice(0,3);
  if (!r.rule) throw {code:"invalid_json"};
  return r;
}
function reteachCard(it){
  if (!RT.rt && !RT.rtErr) return `<div class="center" style="padding-block:20px"><div class="spinner"></div><p class="muted">Getting a mini lesson ready just for you</p></div>`;
  if (!RT.rt){
    const L = it.lesson;
    return `<div class="lesson"><span class="lessontag">Let's look again</span>
      ${L ? `<h3>${esc(L.title||"")}</h3><div class="lrule">${paras(L.rule)}</div>${(L.examples||[]).map(e=>`<div class="lex"><div class="lext">${hl(e.text)}</div>${e.note?`<div class="lexn">${esc(e.note)}</div>`:""}</div>`).join("")}` : ""}
      ${it.why ? `<div class="note k"><strong>Here's the key</strong>${esc(it.why)}</div>` : ""}
      <div><button class="btn big" data-act="rtdone">Got it</button></div></div>`;
  }
  const R = RT.rt, i = RT.rpIdx||0, p = R.practice[i];
  const practice = p ? `<div class="lcheck"><div class="label">Practice ${i+1} of ${R.practice.length}</div><p style="font-weight:700">${hl(p.q)}</p>
    <div class="choices">${p.choices.map((c,j)=>{ const tried = (RT.rpTried||[]).includes(j); const ok = RT.rpOk && j===p.answer;
      return `<button class="choice ${ok?"right":tried?"wrong":""}" data-act="rpick" data-i="${j}" ${RT.rpOk||tried?"disabled":""}><b>${"ABC"[j]}</b><span>${hl(c)}</span></button>`; }).join("")}</div>
    ${RT.rpOk ? `<div class="note good pop"><strong>Yes!</strong>${esc(p.why||"")}</div><div><button class="btn" data-act="${i+1<R.practice.length?"rpnext":"rtdone"}">${i+1<R.practice.length?"Next one":"I've got it now!"}</button></div>`
      : (RT.rpTried||[]).length ? `<div class="note warn"><strong>Not yet</strong>Look back at the rule and the steps, then try again.</div>` : ""}</div>`
    : `<div><button class="btn big" data-act="rtdone">I've got it now!</button></div>`;
  return `<div class="lesson">
    <div class="spread"><span class="lessontag">Let's learn it again</span>${canSpeak?`<button class="play" data-act="sayrt">${SPEAK} Read it to me</button>`:""}</div>
    ${R.whatHappened ? `<div class="note k"><strong>What happened</strong>${esc(R.whatHappened)}</div>` : ""}
    <div class="wboard"><div class="wbtitle">${esc(R.title||"Let's try it a new way")}</div><div class="lrule">${paras(R.rule)}</div><div class="wbtray"><i style="--m:#e5484d"></i><i style="--m:#3d7be0"></i><i style="--m:#2f9e5b"></i><span></span></div></div>
    ${(R.steps||[]).length ? `<div class="steps">${R.steps.map((s,j)=>`<div class="stp"><span class="num">${j+1}</span><span>${esc(s)}</span></div>`).join("")}</div>` : ""}
    ${(R.examples||[]).length ? `<div class="label lexlabel">Look at these examples</div><div class="lexamples">${R.examples.map((e,i)=>`<div class="lex sticky s${i%4}"><div class="lext">${hl(e.text)}</div>${e.note?`<div class="lexn">${esc(e.note)}</div>`:""}</div>`).join("")}</div>` : ""}
    ${practice}
  </div>`;
}
function lessonCard(it){
  const L = it.lesson, ch = L.check;
  return `<div class="lesson">
    <div class="spread"><span class="lessontag">Learn it first</span>${canSpeak?`<button class="play" data-act="saylesson">${SPEAK} Read it to me</button>`:""}</div>
    <div class="wboard"><div class="wbtitle">${esc(L.title||"Here's the rule")}</div>
      <div class="lrule">${paras(L.rule)}</div>
      <div class="wbtray"><i style="--m:#e5484d"></i><i style="--m:#3d7be0"></i><i style="--m:#2f9e5b"></i><span></span></div></div>
    ${(L.examples||[]).length ? `<div class="label lexlabel">Look at these examples</div><div class="lexamples">${L.examples.map((e,i)=>`<div class="lex sticky s${i%4}"><div class="lext">${hl(e.text)}</div>${e.note?`<div class="lexn">${esc(e.note)}</div>`:""}</div>`).join("")}</div>` : ""}
    ${ch ? `<div class="lcheck"><div class="yourturn"><span class="ytdragon">${S.kid?.look ? dragonSVG(S.kid.look, 64) : "🐉"}</span><div><div class="yttag">Your turn! Try one with me</div><p class="ytq">${hl(ch.q)}</p></div></div>
      <div class="choices">${ch.choices.map((c,i)=>{ const picked = RT.lpick===i; const cls = RT.lpick!=null ? (i===ch.answer ? "right" : picked ? "wrong" : "") : "";
        return `<button class="choice ${cls}" data-act="lcheck" data-i="${i}" ${RT.lpick!=null&&RT.lpick===ch.answer?"disabled":""}><b>${"ABC"[i]}</b><span>${hl(c)}</span></button>`; }).join("")}</div>
      ${RT.lpick!=null ? `<div class="note ${RT.lpick===ch.answer?"good":"warn"} pop"><strong>${RT.lpick===ch.answer?"You've got it!":"Look again"}</strong>${RT.lpick===ch.answer?esc(ch.why||""):"Check the rule above and try another one."}</div>` : ""}</div>` : ""}
    <div><button class="btn big" data-act="lessondone" ${ch && RT.lpick!==ch.answer ? "disabled" : ""}>${ch && RT.lpick!==ch.answer ? "Try the one above first" : "Now I'll try!"}</button></div>
  </div>`;
}
function taskMC(it){
  const letters = "ABCDEF", ev = it.evidence && !S.kid.current?.checkpoint ? it.evidence : null, aLocked = RT.finished || RT.aDone;
  return `${passageCard(it)}
  <div class="sec qbox">${secTag("❓", ev ? "Part A" : "Question")}<p class="question">${esc(it.question)}</p></div>
  <div class="choices">${it.choices.map((ch,i) => {
    let cls = ""; if (RT.tried?.includes(i)) cls = "wrong"; if (aLocked && i===it.answer) cls = "right";
    return `<button class="choice ${cls}" data-act="choose" data-i="${i}" ${aLocked||RT.tried?.includes(i)?"disabled":""}><b>${letters[i]}</b><span>${esc(ch)}</span></button>`; }).join("")}</div>
  ${!aLocked && !RT.hint && !S.kid.current?.checkpoint ? `<div><button class="btn ghost" data-act="hint">Hint</button></div>` : ""}
  ${RT.hint && !aLocked ? `<div class="note k"><strong>Hint</strong>${esc(it.hint||"Reread the text and look for clues.")}</div>` : ""}
  ${RT.tried?.length && !aLocked ? `<div class="note warn">Not quite. Take another look and try again.</div>` : ""}
  ${ev && aLocked ? `<div class="partb">${!RT.finished ? `<div class="note ${RT.partA>=0.85?"good":"warn"}"><strong>${RT.partA>=0.85?"Part A done!":"That's the Part A answer"}</strong>Now find the proof in the passage.</div>` : ""}
    <div class="sec qbox">${secTag("🔍","Part B: find the proof")}<p class="question">${esc(ev.question||"Which sentence from the passage best supports your answer to Part A?")}</p></div>
    <div class="choices">${ev.choices.map((ch,i) => { let cls = ""; if (RT.bTried?.includes(i)) cls = "wrong"; if (RT.finished && i===ev.answer) cls = "right";
      return `<button class="choice quote ${cls}" data-act="chooseb" data-i="${i}" ${RT.finished||RT.bTried?.includes(i)?"disabled":""}><b>${letters[i]}</b><span>${esc(ch)}</span></button>`; }).join("")}</div>
    ${RT.bTried?.length && !RT.finished ? `<div class="note warn">Not quite. Which sentence proves your Part A answer? Reread around it.</div>` : ""}</div>` : ""}
  ${RT.finished ? `<div class="note pop ${RT.score>=0.85?"good":RT.score>0?"warn":"bad"}"><strong>${RT.score>=0.85?esc(RT.cheer||"Yes!"):RT.score>0?"Got there!":"Here's the answer"}</strong>${esc(it.why||"")}</div>` : ""}`;
}
function proofList(it){
  const s = (it.sentence||"") + " " + (it.answer||"");
  const list = ["Capital letters (first word, names, days, places, I)", "End marks (. ? !)", "Commas"];
  if (/'/.test(it.answer||"") || it.skill==="gram.apostrophes") list.push("Apostrophes (it's, Sam's, dragons')");
  if (/"/.test(it.answer||"") || it.skill==="gram.dialogue") list.push("Quotation marks and the comma before them");
  if (it.skill==="gram.usage" || it.skill==="gram.sentences") list.push(it.skill==="gram.usage" ? "Verbs match the time (past or now)" : "Each sentence is complete, no run-ons");
  return list;
}
function gateList(items, title, split){
  if (!items || !items.length) return "";
  RT.gate = RT.gate || [];
  return `<div class="sec gatebox">${secTag("✅","Check your work")}<div class="gatesub">${esc(title)}</div>${items.map((c,i)=>`${split>0 && i===split ? '<div class="label gsplit">Then check your work</div>' : ""}<label class="check"><input type="checkbox" class="gate" data-i="${i}" ${RT.gate[i]?"checked":""}><span>${esc(c)}</span></label>`).join("")}</div>`;
}
const PROOF_ROUTINE = k => (k && (k.grade||4) <= 3)
  ? ["Reread it. Does it answer the question?", "Every sentence starts with a capital letter and ends with . ! or ?", "Look at each word. Fix any you are not sure how to spell.", "Whisper it out loud. Does every sentence sound right?"]
  : ["Meaning: reread it. Does every sentence stick to the question, with nothing off topic?", "Sentences: each one is complete, starts with a capital and ends with an end mark. No run-ons.", "Details: check commas, apostrophes, names, and any word you often misspell.", "Read it out loud in a quiet voice and fix anything that sounds wrong."];
const needsProof = it => !!it && (it.type==="org" || /^(write\.(?!sentences)|std\.(expository|summarize|research))/.test(it.skill||""));
const chkItems = it => needsProof(it) ? (it.lookFor||[]).concat(PROOF_ROUTINE(S.kid)) : (it.lookFor||[]);
const gateDone = items => !items || !items.length || items.every((_,i)=>RT.gate?.[i]);
function taskFix(it){
  const paper = RT.mode==="paper";
  const fixSteps = sentSplit(it.instructions||"Fix the mistakes.").filter(t => !/^(then\s+|now\s+)?(re-?write|write|copy)\b/i.test(t)).concat(RT.finished ? [] : ["Tap the pink note and change the wrong words, then tap Check."]).join(" ");
  return `${stepsCard(fixSteps)}
  ${RT.finished || paper ? `<div class="sec fixbox">${secTag("🔎","Find the mistakes")}<div class="sentence">${esc(it.sentence)}</div></div>` : ""}
  ${!RT.finished ? `<div class="row">${modeToggle()}</div>
    ${paper ? `<p class="muted">Write the fixed sentence on your paper. When you're done, check it.</p>${gateList(proofList(it), "Proofread your paper one rule at a time and check each one off.")}<div><button class="btn gated" data-act="fixreveal" ${!gateDone(proofList(it))?"disabled":""}>Check my paper</button></div>`
      : `<div class="sec fixbox">${secTag("✏️","Fix the mistakes right on the note")}
        ${RT.fixStarted ? "" : `<label for="fixin" class="fixtap" id="fixtap"><span class="fxhand" aria-hidden="true">👆</span>Tap the sentence, then change the words that are wrong</label>`}
        <textarea id="fixin" class="grow sentence fixnote" rows="2" autocomplete="off" spellcheck="false" aria-label="The sentence to fix">${esc(RT.typed||it.sentence)}</textarea>
        <div class="fixtools"><button class="link" data-act="fixreset">Start over</button></div></div>
      ${RT.fixMsg ? `<div class="note warn pop"><strong>Change the words first</strong>The note still has the mistakes in it. Tap the sentence, fix the wrong words, then tap Check.</div>` : ""}${gateList(proofList(it), "Proofread one rule at a time. Reread your sentence and check each one off.")}<div><button class="btn gated" data-act="fixcheck" ${RT.busy||!gateDone(proofList(it))?"disabled":""}>${RT.busy?"Checking":"Check"}</button></div>`}` : ""}
  ${RT.reveal && !RT.finished ? `<div class="note k"><strong>The fixed sentence</strong><span class="diff">${wordDiff(it.sentence, it.answer)}</span></div>
    <p>Look at your paper. How did you do?</p><div class="row"><button class="btn soft" data-act="fixself" data-v="1">I got every fix</button><button class="btn ghost" data-act="fixself" data-v="0.7">I missed one</button><button class="btn ghost" data-act="fixself" data-v="0.4">I missed a few</button></div>` : ""}
  ${RT.finished ? `<div class="note pop ${RT.score>=0.85?"good":"warn"}"><strong>${RT.score>=0.85?esc(RT.cheer||"Nailed it!"):"Almost"}</strong>${RT.fixed?`<b>You fixed ${RT.fixed.fixed} of ${RT.fixed.total}.</b> `:""}${RT.note?esc(RT.note)+"<br>":""}${RT.fixed?.missed?.length?`<span class="small">Still to fix: ${RT.fixed.missed.map(esc).join("; ")}</span><br>`:""}<span class="diff">${wordDiff(it.sentence, it.answer)}</span><br><span class="muted small">${esc(it.why||"")}</span></div>` : ""}`;
}
const dictWords = t => String(t||"").replace(/[^A-Za-z0-9'’\s-]/g," ").split(/\s+/).filter(Boolean);
const DICT_ROUTINE = ["Every sentence starts with a capital letter", "Every sentence ends with . ! or ?", "I read it back out loud and it matches what I heard"];
function taskDict(it){
  const paper = RT.mode==="paper";
  const ws = it.words;
  let list;
  if (!RT.reveal){
    list = ws.map((w,i) => `<div class="wordrow"><span class="num">${i+1}</span>
      ${paper ? `<span class="muted">Write word ${i+1} on your paper</span>` : `<textarea id="dw${i}" class="grow" rows="1" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="${it.skill==="paper.dictation"?"Type the whole sentence":"Type just the word"}">${esc(RT.typed?.[i]||"")}</textarea>`}
      ${canSpeak ? `<button class="play" data-act="say" data-i="${i}">${SPEAK} Hear it</button>` : `<button class="play" data-act="peek" data-i="${i}">Grown-up</button>`}</div>
      ${canSpeak && it.skill==="paper.dictation" ? `<div class="wbw"><span class="small muted">One word at a time:</span>${dictWords(w.word).map((_,j)=>`<button class="wchip" data-act="sayw" data-i="${i}" data-j="${j}" aria-label="Hear word ${j+1}">${j+1}</button>`).join("")}<button class="wchip slow" data-act="sayslow" data-i="${i}">Slow</button></div>` : ""}
      ${RT.peek===i ? `<div class="note k small">Read aloud: <b>${esc(w.word)}</b>. ${esc(w.sentence||"")}</div>`:""}`).join("");
  } else {
    list = ws.map((w,i) => {
      const typedOK = !paper && norm(RT.typed?.[i]).toLowerCase()===norm(w.word).toLowerCase();
      const mapped = (w.graphemes?.length && w.graphemes.join("").toLowerCase()===w.word.toLowerCase()) ? `<span class="map">${w.graphemes.map(g=>`<span>${esc(g)}</span>`).join("")}</span>` : `<span class="map"><span>${esc(w.word)}</span></span>`;
      return `<div class="wordrow"><span class="num">${i+1}</span><div>${mapped}${!paper && !typedOK ? `<div class="small" style="color:var(--bad)">You wrote: ${esc(RT.typed?.[i]||"(blank)")}</div>`:""}</div>
      ${paper && !RT.finished ? `<div class="mark"><button class="yes ${RT.marks[i]===1?"on":""}" data-act="markw" data-i="${i}" data-v="1" aria-label="Got it">Got it</button><button class="no ${RT.marks[i]===0?"on":""}" data-act="markw" data-i="${i}" data-v="0" aria-label="Missed">Missed</button></div>` : `<span class="${(paper?RT.marks[i]===1:typedOK)?"up":"down"}">${(paper?RT.marks[i]===1:typedOK)?"Yes":"Fix"}</span>`}</div>`; }).join("");
  }
  return `<div class="sec spellbox">${secTag("🔤","Spelling pattern")}<div class="sticky s1 spellnote"><div class="sptitle">${esc(it.pattern||"Spelling")}</div>${it.teach?`<div class="sptext">${esc(it.teach)}</div>`:""}</div></div>
  ${!RT.reveal ? `<div class="row">${modeToggle()}</div><p class="muted">${canSpeak?"Tap Hear it, then spell the word.":"Ask a grown-up to read each word."} ${paper?"Use your best handwriting.":""}</p>` : `<p class="muted">Each box is one sound. ${paper?"Check each word on your paper.":""}</p>`}
  <div class="words">${list}</div>
  ${!RT.reveal && it.skill==="paper.dictation" ? gateList(DICT_ROUTINE, "Before you check: look at your sentences and check off each step.") : ""}
  ${!RT.reveal ? `<div><button class="btn ${it.skill==="paper.dictation"?"gated":""}" data-act="dictcheck" ${it.skill==="paper.dictation"&&!gateDone(DICT_ROUTINE)?"disabled":""}>${paper?"Check my paper":"Check my spelling"}</button></div>` : ""}
  ${RT.reveal && paper && !RT.finished ? `<div><button class="btn" data-act="dictdone" ${RT.marks.some(m=>m==null)?"disabled":""}>Done checking</button></div>` : ""}
  ${RT.finished && RT.score<1 ? `<div class="note warn">Missed ones: say each sound as you write the boxes, then write the word 3 times on paper.</div>` : ""}`;
}
function photoBlock(){
  if (!S.imgOK || !S.sample) return "";
  return `<div class="photo"><label class="btn soft" for="photoin" style="display:inline-block">${RT.photo?"Change photo":"Add a photo of my paper"}</label>
  <input type="file" id="photoin" accept="image/*" capture="environment" class="hidden">
  ${RT.photoURL?`<img src="${RT.photoURL}" alt="Photo of their paper">`:""}</div>`;
}
// Stop personal details (emails, phone numbers, street addresses, links) before an answer is sent anywhere.
function personalInfo(t){
  t = String(t||"");
  if (/[\w.+-]+@[\w-]+\.[\w.]+/.test(t)) return "an email address";
  if (/(\+?1[\s.-]?)?\(?\d{3}\)?[\s.-]\d{3}[\s.-]\d{4}\b/.test(t)) return "a phone number";
  if (/\b\d{2,6}\s+(?:[A-Za-z]+\s){1,2}(street|st|avenue|ave|road|rd|lane|ln|drive|dr|boulevard|blvd|court|ct|circle|cir|terrace|parkway)\b\.?/i.test(t)) return "a street address";
  if (/https?:\/\/|www\./i.test(t)) return "a web link";
  return "";
}
const personalMsg = what => `It looks like your answer has ${what} in it. Please take out personal details like your name, address, phone number or email before you send it.`;
function feedbackBlock(){
  const f = RT.feedback; if (!f) return "";
  return `<div class="stack pop"><div class="fbstars" aria-label="${f.score} of 3 stars">${Array.from({length:3},(_,i)=>STAR.replace('class="star"',`class="star ${i<f.score?"":"off"}"`)).join("")}</div>
  ${f.transcript?`<div class="note k"><strong>What we read</strong>${esc(f.transcript)}</div>`:""}
  <p class="muted small">This feedback was written by AI, not a person.</p>
  <div class="note good"><strong>What's working</strong>${esc(f.glow)}</div>
  <div class="note warn"><strong>Next step</strong>${esc(f.grow)}</div>
  ${f.thinSentence?`<div class="note warn"><strong>Add a detail to this sentence</strong>“${esc(f.thinSentence)}”</div>`:""}
  ${f.tryThis?`<div class="note k"><strong>Try this now</strong>${esc(f.tryThis)}</div>`:""}
  ${f.handwriting?`<div class="note k"><strong>Handwriting tip</strong>${esc(f.handwriting)}</div>`:""}${rewardBlock()}</div>`;
}
function selfCheck(list){
  return `<div class="stack" style="gap:8px">${list.map((c,i)=>`<label class="check"><input type="checkbox" id="sc${i}" ${RT.checks?.[i]?"checked":""} data-act="tick" data-i="${i}"><span>${esc(c)}</span></label>`).join("")}</div>`;
}
const NAME_BASE = ["Santa","Christmas"];
const NOT_NAMES = new Set("hello hi hey dear please thank thanks yes yes no okay ok oh wow well love sincerely yours your from merry happy best then also but and the this that there they she he we you it its what when where why how who which first next last finally after before now so if because maybe always never today tomorrow yesterday good great".split(" "));
const NOUNISH = /^(a|an|the|some|this|that|these|those|my|your|his|her|our|their|green|black|red|pink|sugar|ginger|chocolate|of|two|three|many|more|baked|fresh|warm)$/i;
function taskNames(){
  const k = S.kid, it = k?.current?.items?.[k.current.idx];
  const names = new Set(NAME_BASE); if (k?.name) names.add(k.name);
  if (k?.petName && /^[A-Z][a-z]+$/.test(k.petName)) names.add(k.petName);
  // Skip titles and headings (they are in Title Case), and any word the task also writes in lowercase, so "octopus" is never treated as a name.
  const src = it ? [it.passage, it.prompt, it.question, it.example].filter(Boolean).join(" \n ").split("\n").filter(l => !/^\s*#/.test(l)).join("\n") : "";
  // A name is a word capitalized in the middle of a sentence that never appears in lowercase in the task. Greeting and common words never count.
  for (const m of src.matchAll(/[a-z,;]\s+([A-Z][a-z]{2,})\b/g)) if (!NOT_NAMES.has(m[1].toLowerCase()) && !new RegExp(`\\b${m[1].toLowerCase()}\\b`).test(src)) names.add(m[1]);
  return [...names];
}
function nameLow(x, names){
  let seen = false, low = null;
  for (const n of names || []){
    if (!new RegExp(`\\b${n}\\b`, "i").test(x)) continue;
    seen = true;
    const re = new RegExp(`(^|[^A-Za-z'’])(${n.toLowerCase()})(?![A-Za-z])`, "g"); let m;
    while ((m = re.exec(x))){
      const before = x.slice(0, m.index + m[1].length).trim().split(/\s+/).pop() || "", after = x.slice(m.index + m[0].length).trim().split(/\s+/)[0] || "";
      if (n!=="Christmas" && n!=="Santa" && (NOUNISH.test(before) || /^(oil|oils|tree|trees|branch|dough|cutter|cutters|jar|jars|sheet|crumbs|jam|ring|rings|red)\b/i.test(after))) continue;
      low = m[2]; break;
    }
    if (low) break;
  }
  return {seen, low};
}
function convCheck(t, names){
  const x = String(t||"").trim(), has = x.length > 0;
  const nm = has ? nameLow(x, names || []) : {seen:false, low:null};
  const lowStart = has && /(?:^|\n+\s*|[.!?]\s+)["“'‘(]?[a-z]/.test(x);
  const ap = has ? x.match(APOS_RE) : null, dm = has ? x.match(DAYMON_RE) : null;
  const lowI = has && LOWI_RE.test(x);
  const hasI = has && /\bI\b/.test(x) || lowI;
  const hasDM = has && (DAYMON_RE.test(x) || /\b(?:Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday|January|February|March|April|June|July|August|September|October|November|December)\b/.test(x));
  const hasAp = has && (/\b\w+['’](?:s|t|re|ve|ll|d|m)\b/.test(x) || !!ap);
  const sent = has && /[.!?]/.test(x) && x.split(/\s+/).length >= 3;
  const SUB = /^["“'‘(]?(if|when|because|although|though|after|before|while|since|as|until|once|unless|whenever|even|on|in|at|during|last|next|yesterday|today|tonight|one|every|then|first|second|third|finally|suddenly|later|soon|now|so|well|yes|no|oh|wow|for|with|by|from|inside|outside|under|over|behind|near|early|late|[a-z]+ly)\b/i;
  const sents = x.split(/(?<=[.!?])\s+/).filter(Boolean);
  const SPL = /^([^,"“”]+),\s+(he|she|it|they|we|I|you|the|a|an|my|his|her|their|our|this|that|there)\s+[a-z']+/i;
  const splice = sents.find(t => { if (SUB.test(t) || /["“”]/.test(t)) return false; const m = t.match(SPL); return !!m && m[1].trim().split(/\s+/).length >= 3 && !/\b(said|asked|yelled|called|shouted|whispered|replied)$/i.test(m[1].trim()); });
  const longRun = sents.find(t => t.split(/\s+/).length >= 32);
  const okBound = !sent && !sents.some(t=>/[.!?]$/.test(t)) ? null : (splice || longRun) ? false : true;
  // null = nothing to check yet (stays gray); true = shown correctly; false = needs a fix
  return [
    {label:"Every sentence starts with a capital", ok: !has ? null : lowStart ? false : (sent || x.split(/\s+/).length>=3 ? true : null), hint:"Look at the first letter of each sentence."},
    {label:"Ends with . ! or ?", ok: !sent && has ? null : !has ? null : /[.!?]["”']?$/.test(x) ? true : false, hint:"Finish with an end mark."},
    {label:"The word I is a capital", ok: !hasI ? null : lowI ? false : true, hint:"Change a small i to a capital I.", opt:true},
    {label:"Names start with a capital", ok: !nm.seen ? null : nm.low ? false : true, hint: nm.low ? `Capitalize ${nm.low}.` : "", opt:true},
    {label:"Days and months start with a capital", ok: !hasDM ? null : dm ? false : true, hint: dm ? `Capitalize ${dm[0]}.` : "", opt:true},
    {label:"Apostrophes in contractions", ok: !hasAp ? null : ap ? false : true, hint: ap ? `${ap[0]} needs an apostrophe.` : "", opt:true},
    {label:"Each sentence is one complete thought", ok: !has ? null : okBound, hint: splice ? "Two complete thoughts need a period and a capital, not just a comma. Read it out loud: where does your voice stop?" : "That sentence is really long. Read it out loud and find where your voice stops."},
  ];
}
function convHTML(t){
  return `<div class="label" style="grid-column:1/-1">Conventions check · each one turns green when you use it correctly</div>` + convCheck(t, taskNames()).filter(c => !c.opt || c.ok !== null).map(c => `<div class="orgci ${c.ok===true?"on":""}">${CHECKI}<span>${esc(c.label)}${c.ok===false && c.hint ? `<br><span class="convhint">${esc(c.hint)}</span>` : ""}</span></div>`).join("");
}
// ====== Kid-friendly page pieces ======
const secTag = (icon, label) => `<span class="sectag"><span class="si" aria-hidden="true">${icon}</span>${esc(label)}</span>`;
function sentSplit(text){
  return String(text||"").split(/\n+/).map(l => l.replace(/^\s*(\d+[.)]|[-*•])\s*/,"").trim()).filter(Boolean)
    .flatMap(l => (l.match(/[^.!?]+[.!?]+["”')]*\s*|[^.!?]+$/g)||[l]).map(x=>x.trim()).filter(Boolean));
}
// Directions as numbered steps. With tap=true, each step can be tapped to check it off.
function stepsCard(text, tap, label){
  const ss = sentSplit(text);
  if (!ss.length) return "";
  const body = ss.length === 1 ? `<div class="dirone">${esc(ss[0])}</div>`
    : `<ol class="dirsteps">${ss.map((t,i)=>`<li class="${tap?"dseg":""} ${tap&&RT.under?.[i]?"on":""}" ${tap?`data-act="undl" data-i="${i}" role="button" tabindex="0"`:""}><span class="dnum">${i+1}</span><span class="dtxt">${esc(t)}</span></li>`).join("")}</ol>`;
  return `<div class="sec dirbox">${secTag("🎯", label||"What to do")}${body}${tap && ss.length>1 && !RT.finished ? `<div class="dirhint">Tap a step when you've done it.</div>` : ""}</div>`;
}
const passageCard = it => it.passage ? `<div class="sec readbox">${secTag("📖","Read this")}<div class="passage">${richPassage(it.passage)}</div></div>` : "";
const writeBox = (inner, label) => `<div class="sec writebox">${secTag("✏️", label||"Write it here")}${inner}</div>`;
function dirHTML(text){
  let n = 0;
  const lines = String(text||"").split(/\n+/).filter(l=>l.trim());
  return lines.map(line => { const pre = (line.match(/^\s*\d+[.)]\s*/)||[""])[0], rest = line.slice(pre.length); const segs = (rest.match(/[^.!?]+[.!?]*["”']?\s*/g)||[rest]); if (segs.length) segs[0] = pre + segs[0]; return `<p>${segs.map(seg => { const i = n++; return `<span class="dseg ${RT.under?.[i]?"on":""}" data-act="undl" data-i="${i}">${esc(seg)}</span>`; }).join("")}</p>`; }).join("");
}
function taskOpen(it){
  const paper = RT.mode==="paper";
  return `${passageCard(it)}
  ${stepsCard(it.prompt, !RT.finished)}
  ${RT.finished && it.lookFor?.length ? `<div class="note k"><strong>What a strong answer does</strong>${it.lookFor.map(esc).join(" · ")}</div>` : ""}
  ${!RT.finished ? `<div class="row">${modeToggle()}</div>
    ${paper ? `<p class="muted">Write your answer on paper.${S.imgOK&&S.sample?" Then snap a photo of it.":" Then check it against the list."}</p>${photoBlock()}
      ${S.imgOK&&S.sample && !RT.selfMode ? gateList(chkItems(it), "Before you send it, reread your paper and check off each part you did.", needsProof(it)?(it.lookFor||[]).length:0) : ""}
      ${S.imgOK&&S.sample ? `<div class="row"><button class="btn gated" data-act="opensend" ${!RT.photo||RT.busy||!gateDone(chkItems(it))?"disabled":""}>${RT.busy?"Reading your paper":"Get feedback"}</button><button class="link" data-act="openselfmode">No photo? Check it myself</button></div>` : ""}
      ${(!S.imgOK||!S.sample||RT.selfMode) ? `${selfCheck(it.lookFor||["I answered the question","I used details","I wrote complete sentences"])}<div><button class="btn" data-act="openself" ${RT.checks.some(Boolean)?"":"disabled"}>I'm done</button></div>` : ""}`
    : `${writeBox(`<textarea id="openin" class="lined" placeholder="Write here">${esc(RT.typed||"")}</textarea>${openNeedsMin(it)?`<div class="wcount" id="wcount">${wcLine(RT.typed, minOpen(S.kid))}</div>`:""}<p class="muted small savenote">Your writing saves as you go.</p>`)}
      <div class="convbox" id="convbox">${convHTML(RT.typed)}</div>
      ${gateList(chkItems(it), "Before you send it, reread and check off each part you did.", needsProof(it)?(it.lookFor||[]).length:0)}
      <div><button class="btn gated" data-act="opensend" ${RT.busy||!gateDone(chkItems(it))||(openNeedsMin(it)&&wc(RT.typed)<minOpen(S.kid))?"disabled":""}>${RT.busy?"Reading your writing":S.sample?"Get feedback":"I'm done"}</button></div>`}` : ""}
  ${RT.sillyMsg && !RT.finished ? `<div class="note warn"><strong>That made me smile!</strong>${esc(RT.sillyMsg)}</div>` : ""}
  ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
  ${feedbackBlock()}
  ${RT.finished && it.example ? `<details><summary class="link" style="display:inline">See a strong example</summary><div class="note k" style="margin-top:8px">${esc(it.example)}</div></details>` : ""}`;
}

// ====== Multi paragraph organizer ======
const CHECKI = `<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#fff" stroke="#c4cde0" stroke-width="2.5"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
const APOS_RE = /\b(dont|cant|didnt|doesnt|isnt|wasnt|couldnt|wouldnt|shouldnt|arent|werent|hasnt|havent|hadnt|theyre|youre|thats|whats|im|ive)\b/i;
const LOWI_RE = /(^|[\s"“(])i(?=[\s.,!?;:'’"”)]|$)/;
const DAYMON_RE = /\b(monday|tuesday|wednesday|thursday|friday|saturday|sunday|january|february|april|june|july|august|september|october|november|december)\b/;
// ====== Writing minimums (grade based; a grown-up can change them in settings) ======
const wc = t => (String(t||"").match(/[A-Za-z0-9][A-Za-z0-9'’-]*/g)||[]).length;
const MIN_OPEN_BY_G = [0,12,20,30,40,50,60,70,80], MIN_DETAIL_BY_G = [0,4,5,6,7,8,9,10,10];
const minOpen = k => k?.minOpen > 0 ? k.minOpen : MIN_OPEN_BY_G[clamp(k?.grade||3,1,8)];
const minDetail = k => k?.minDetail > 0 ? k.minDetail : MIN_DETAIL_BY_G[clamp(k?.grade||3,1,8)];
const isDetailSlot = s => /^\s*details?\b/i.test(s?.label||"");
const openNeedsMin = it => it.type==="open" && SKILLS[it.skill]?.strand==="write" && it.skill!=="write.sentences";
const wcLine = (t, n) => { const w = wc(t); return `<span class="${w>=n?"ok":""}">${w} of ${n} words${w>=n?" ✓":""}</span>`; };
const orgKey = (p,s) => p+"-"+s;
function slotCheck(t, slot){
  t = String(t||"").trim();
  if (!t) return {ok:false, msg:""};
  if (isDetailSlot(slot)){ const n = minDetail(S.kid), w = wc(t); if (w < n) return {ok:false, msg:`Add more detail: ${w} of ${n} words.`}; }
  if (t.split(/\s+/).length < 4) return {ok:false, msg:"Keep going, add a few more words."};
  if (!/^["“'‘]?[A-Z]/.test(t)) return {ok:false, msg:"Start with a capital letter."};
  if (!/[.!?]["”'’]?$/.test(t)) return {ok:false, msg:"End with a . or ! or ?"};
  if (LOWI_RE.test(t)) return {ok:false, msg:"The word I is always a capital letter."};
  const ap = t.match(APOS_RE); if (ap) return {ok:false, msg:`${ap[0]} needs an apostrophe.`};
  return {ok:true, msg:""};
}
function orgTotals(it){ let done = 0, total = 0; it.paragraphs.forEach((p,pi) => p.slots.forEach((s,si) => { total++; if (slotCheck(RT.org?.[orgKey(pi,si)], s).ok) done++; })); return {done, total}; }
function taskOrg(it){
  RT.org = RT.org || {};
  if (RT.finished){
    return `${passageCard(it)}${stepsCard(it.prompt)}
    <div class="label">What you wrote</div><div class="passage" style="background:#fff;border-style:solid;border-color:var(--line)">${paras(RT.typed||"")}</div>
    ${feedbackBlock()}${it.example ? `<details><summary class="link" style="display:inline">See a strong example</summary><div class="note k" style="margin-top:8px">${esc(it.example)}</div></details>` : ""}`;
  }
  const {done, total} = orgTotals(it), dis = RT.busy ? "disabled" : "";
  return `${passageCard(it)}
  ${stepsCard(it.prompt)}
  <div class="orgprog" aria-live="polite"><b id="orgcount">${done} of ${total} parts done</b><span class="orgbar"><i id="orgbar" style="width:${Math.round(done/total*100)}%"></i></span></div>
  <div class="orgcheck">${it.paragraphs.map((p,pi)=>`<div class="orgcg"><h4>${esc(p.name)}</h4>${p.slots.map((s,si)=>`<div class="orgci ${slotCheck(RT.org[orgKey(pi,si)], s).ok?"on":""}" id="ci-${orgKey(pi,si)}">${CHECKI}<span>${esc(s.label)}</span></div>`).join("")}</div>`).join("")}</div>
  ${it.paragraphs.map((p,pi)=>`<div class="orgpar op${pi%4}"><h3>Paragraph ${pi+1}: ${esc(p.name)}</h3>${p.slots.map((s,si)=>{ const key = orgKey(pi,si), v = RT.org[key]||"", ok = slotCheck(v, s).ok, det = isDetailSlot(s);
    return `<div class="orgslot ${det?"detailslot":""}"><label for="o-${key}"><span class="orgbadge ${ok?"on":""}" id="bd-${key}">${CHECKI}</span><span>${esc(s.label)}</span>${det?`<span class="dmin">at least ${minDetail(S.kid)} words</span>`:""}</label>${s.hint?`<div class="small ${det?"dq":"muted"}">${det?"🔍 ":""}${esc(s.hint)}</div>`:""}<textarea id="o-${key}" class="grow orgin" data-p="${pi}" data-s="${si}" rows="1" autocomplete="off" placeholder="${esc(s.starter||"Type one sentence")}" ${dis}>${esc(v)}</textarea><div class="small orgmsg" id="ms-${key}"></div></div>`; }).join("")}</div>`).join("")}
  ${RT.sillyMsg && !RT.finished ? `<div class="note warn"><strong>That made me smile!</strong>${esc(RT.sillyMsg)}</div>` : ""}
  ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
  ${gateList(PROOF_ROUTINE(S.kid), "Check your work before you send it.")}
  <div class="row"><button class="btn big gated" id="orgsend" data-act="orgsend" ${done<total||RT.busy||!gateDone(PROOF_ROUTINE(S.kid))?"disabled":""}>${RT.busy?"Reading your writing":S.sample?"Get feedback":"I'm done"}</button><span class="muted small" id="orghelp" ${done>=total?"hidden":""}>Fill every box to finish.</span></div>`;
}
function updateOrg(ta){
  const c = S.kid?.current, it = c?.items?.[c.idx]; if (!it || it.type!=="org") return;
  RT.org = RT.org || {};
  const key = orgKey(ta.dataset.p, ta.dataset.s), slot = it.paragraphs[+ta.dataset.p]?.slots?.[+ta.dataset.s], was = slotCheck(RT.org[key], slot).ok;
  RT.org[key] = ta.value;
  const ok = slotCheck(ta.value, slot).ok;
  document.getElementById("ci-"+key)?.classList.toggle("on", ok);
  document.getElementById("bd-"+key)?.classList.toggle("on", ok);
  const m = document.getElementById("ms-"+key); if (m){ if (isDetailSlot(slot) && ta.value.trim() && !ok) m.innerHTML = wcLine(ta.value, minDetail(S.kid)); else m.textContent = ""; }
  const {done, total} = orgTotals(it);
  const cnt = document.getElementById("orgcount"); if (cnt) cnt.textContent = `${done} of ${total} parts done`;
  const bar = document.getElementById("orgbar"); if (bar) bar.style.width = Math.round(done/total*100)+"%";
  const btn = document.getElementById("orgsend"); if (btn) btn.disabled = done<total || !!RT.busy || !gateDone(PROOF_ROUTINE(S.kid));
  const help = document.getElementById("orghelp"); if (help) help.hidden = done>=total;
  if (ok && !was){ FX.tick(); if (done===total) FX.toast("Every part is done! Read it over.", "good"); }
  scheduleDraft();
}
function showOrgMsg(ta){ const c = S.kid?.current, it0 = c?.items?.[c.idx], slot = it0?.paragraphs?.[+ta.dataset.p]?.slots?.[+ta.dataset.s]; const t = ta.value.trim(), r = slotCheck(t, slot), m = document.getElementById("ms-"+ta.dataset.p+"-"+ta.dataset.s); const nl = t ? nameLow(t, taskNames()).low : null; if (m) m.textContent = t && !r.ok ? r.msg : nl ? `Tip: names start with a capital. Capitalize ${nl}.` : ""; }
document.addEventListener("input", ev => { if (ev.target.classList?.contains("orgin")) updateOrg(ev.target); });
document.addEventListener("input", ev => { if (ev.target.id==="fixin"){ RT.typed = ev.target.value; if (!RT.fixStarted){ RT.fixStarted = true; document.getElementById("fixtap")?.remove(); } } });
document.addEventListener("focusout", ev => { if (ev.target.classList?.contains("orgin")) showOrgMsg(ev.target); });

function taskPaper(it){
  return `<p class="question">${esc(it.instructions)}</p>
  ${it.text?`<div class="copytext">${paras(it.text)}</div>`:""}
  ${!RT.finished ? `<p class="muted">Grab your pencil. When you're done, check your work.</p>
    ${selfCheck(it.checklist||["I took my time","My letters sit on the line","I left spaces between words"])}
    ${photoBlock()}
    <div class="row"><button class="btn" data-act="paperdone" ${RT.busy||(!RT.photo&&!RT.checks.some(Boolean))?"disabled":""}>${RT.busy?"Reading your paper":RT.photo?"Get feedback":"I'm done"}</button></div>` : ""}
  ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
  ${feedbackBlock()}
  ${RT.finished && !RT.feedback ? `<div class="note good"><strong>Pencil power!</strong>Show a grown-up your page.</div>` : ""}`;
}

// ====== My Dragon (spend stars on looks) ======
const DCOLORS = {
  green:{m:"#4cc36b",d:"#2e8f4c",b:"#dcf7bf"}, teal:{m:"#2bb7b3",d:"#1b7f7c",b:"#cdf5f1"},
  purple:{m:"#9a6bff",d:"#6a41cc",b:"#e8dfff"}, red:{m:"#ff5e62",d:"#c93a40",b:"#ffdccc"},
  pink:{m:"#ff8fc7",d:"#d65b98",b:"#ffe8f4"}, gold:{m:"#ffc23d",d:"#d38f00",b:"#fff3c9"},
  ice:{m:"#8fd3ff",d:"#4f9ccc",b:"#f0faff"}, midnight:{m:"#4253a3",d:"#252f66",b:"#b6c3ff"},
  night:{m:"#2a2e38",d:"#121419",b:"#7d8597",speckle:true},
  evergreen:{m:"#1f7a4d",d:"#0f4a2d",b:"#d9f2c4"},
  cranberry:{m:"#c8283c",d:"#7a1022",b:"#ffd1d6"},
  snowy:{m:"#eef4ff",d:"#8fa6cf",b:"#ffffff",speckle:true},
  rainbow:{m:"#ff8fc7",d:"#7a4fd1",b:"#fff6fb",grad:[["0","#ff5a5f"],[".2","#ffa23d"],[".4","#ffe14d"],[".6","#4cd37b"],[".8","#3d9bff"],["1","#a56bff"]]},
  galaxy:{m:"#3b2a8a",d:"#1a1240",b:"#cdbdff",speckle:true,grad:[["0","#1b1446"],[".5","#5b2fa8"],["1","#1e5fb8"]]},
};
const SHOP = [
  {cat:"color", label:"Colors", items:[["green","Leaf green",15],["teal","Ocean teal",15],["purple","Grape",15],["red","Ember red",15],["pink","Bubblegum",15],["gold","Gold",25],["ice","Ice",25],["midnight","Midnight",30],["night","Shadow speckle",35],["rainbow","Rainbow",100],["galaxy","Galaxy",120],["evergreen","Evergreen",30,"xmas"],["cranberry","Cranberry",30,"xmas"],["snowy","Snowy white",30,"xmas"]]},
  {cat:"wings", label:"Wings", items:[["small","Little wings",0],["none","No wings",0],["bat","Big bat wings",30],["feather","Feather wings",40],["butterfly","Butterfly wings",40],["fire","Fire wings",60]]},
  {cat:"horns", label:"Horns", items:[["nubs","Little nubs",0],["none","No horns",0],["ram","Curly horns",25],["antlers","Antlers",30],["unicorn","Unicorn horn",40],["reindeer","Reindeer antlers",30,"xmas"]]},
  {cat:"eyes", label:"Eyes", items:[["round","Round eyes",0],["happy","Happy eyes",10],["big","Big shiny eyes",20],["glasses","Glasses",25],["sparkly","Star eyes",30],["shades","Sunglasses",35]]},
  {cat:"mouth", label:"Mouth", items:[["smile","Smile",0],["grin","Toothy grin",10],["tongue","Silly tongue",10],["wow","Wow!",10],["fang","Little fangs",15]]},
  {cat:"hat", label:"Hats", items:[["none","No hat",0],["bow","Bow",20],["cap","Ball cap",20],["headband","Ninja headband",25],["chef","Chef hat",30],["flowers","Flower crown",35],["tiara","Tiara",40],["wizard","Wizard hat",45],["crown","Crown",50],["santahat","Santa hat",25,"xmas"],["elfhat","Elf hat",25,"xmas"]]},
  {cat:"neck", label:"Neck", items:[["none","Nothing",0],["bowtie","Bow tie",15],["scarf","Striped scarf",20],["necklace","Gem necklace",30],["pearls","Pearl necklace",35],["cape","Hero cape",45],["candyscarf","Candy cane scarf",25,"xmas"],["bells","Jingle bell collar",30,"xmas"]]},
  {cat:"ear", label:"Earrings", items:[["none","No earring",0],["yellowbar","Yellow hoop and bar",25],["sapphire","Tiny sapphire studs",25],["goldhoop","Gold hoops",30],["holly","Holly earrings",25,"xmas"],["bauble","Ornament earrings",30,"xmas"]]},
  {cat:"bag", label:"Bags", items:[["none","No bag",0],["blackpurse","Black leather purse",35],["rainbowbag","Rainbow bag",40],["giftsack","Santa's gift sack",40,"xmas"]]},
  {cat:"magic", label:"Magic", items:[["none","No magic",0],["freckles","Glitter freckles",15],["stars","Star scales",30],["glow","Glow stripes",30],["flametail","Flame tail",35],["frosttail","Frost tail",35],["crystals","Crystal spikes",40],["aura","Magic aura",50],["snowfall","Falling snow",30,"xmas"],["xmaslights","String lights",40,"xmas"]]},
  {cat:"bg", label:"Places", items:[["plain","Plain",0],["sky","Sky",20],["sunset","Sunset",25],["forest","Forest",25],["cave","Crystal cave",35],["night","Starry night",35],["volcano","Volcano",40],["snow","Snowy day",25],["beach","Sunny beach",30],["candy","Candy land",35],["space","Outer space",40],["cabin","Cozy cabin",40],["throne","Throne room",100],["xmastree","Christmas tree room",35,"xmas"],["northpole","North Pole",40,"xmas"]]},
  {cat:"pal", label:"Pals", items:[["none","No pal",0],["puppy","Bulldog puppy",40],["kitten","Kitten",40],["baby","Baby dragon",100],["elf","Holiday elf",40,"xmas"],["reindeer","Reindeer",60,"xmas"],["snowman","Snowman",40,"xmas"],["gingerbread","Gingerbread friend",45,"xmas"]]},
  {cat:"outfit", label:"Outfits", items:[["none","No outfit",0],["armor","Knight armor",120],["gown","Fairy gown",120],["santasuit","Santa suit",110,"xmas"],["elfoutfit","Elf outfit",100,"xmas"]]},
];
const DEFAULT_LOOK = id => ({color: ({pink:"purple", purple:"purple", blue:"blue", orange:"orange", teal:"blue"})[kidColor(id)] || "green", wings:"small", horns:"nubs", eyes:"round", mouth:"smile", hat:"none", neck:"none", bg:"plain", magic:"none", ear:"none", bag:"none", pal:"none", outfit:"none"});
const FREE_OWNED = id => [...SHOP.flatMap(s => s.items.filter(i => i[2]===0).map(i => s.cat+":"+i[0])), "color:"+DEFAULT_LOOK(id).color];
function ensureDragon(k){
  if (!k.look) k.look = DEFAULT_LOOK(k.id);
  if (!Array.isArray(k.owned)) k.owned = FREE_OWNED(k.id);
  for (const f of FREE_OWNED(k.id)) if (!k.owned.includes(f)) k.owned.push(f);
  for (const [key,val] of Object.entries(DEFAULT_LOOK(k.id))) if (!(key in k.look)) k.look[key] = val;
  if (typeof k.spent !== "number") k.spent = 0;
  if (typeof k.petName !== "string") k.petName = "";
}
const starsLeft = k => Math.max(0, (k.stars||0) - (k.spent||0) - (k.faded||0));
// ====== Stars that fade if they aren't spent (a grown-up setting, off by default) ======
// Stars are kept in batches by the day they were earned. Only Daily Quest days (days the child finished a quest) count,
// so weekends, sick days and breaks never use stars up. Spending takes from the oldest batch first.
// Quest days after the batch was earned, not counting today, so stars never vanish the moment the shop opens after a quest.
const wlAfter = (k, day) => { const t = dayKey(); return (k.wlDays||[]).filter(d => d > day && d < t).length; };
function starFade(k){
  if (!(k.fadeDays > 0)){ delete k.starBatches; return; }
  const today = dayKey(); let b = (k.starBatches||[]).filter(x => x && x.n > 0).sort((x,y) => x.day < y.day ? -1 : 1);
  const left = starsLeft(k), sum = b.reduce((a,x) => a + x.n, 0);
  if (left > sum){ const t = b.find(x => x.day===today); if (t) t.n += left - sum; else b.push({day:today, n:left - sum}); } // newly earned stars
  let spend = sum - left; while (spend > 0 && b.length){ const t = Math.min(b[0].n, spend); b[0].n -= t; spend -= t; if (!b[0].n) b.shift(); } // spent: oldest first
  let gone = 0; b = b.filter(x => { if (wlAfter(k, x.day) >= k.fadeDays){ gone += x.n; return false; } return true; });
  if (gone){ k.faded = (k.faded||0) + gone; k.fadeNote = {day:today, n:(k.fadeNote?.day===today ? k.fadeNote.n : 0) + gone}; }
  k.starBatches = b;
}
function fadeNotes(k){
  if (!(k.fadeDays > 0)) return "";
  const today = dayKey(), didToday = (k.wlDays||[]).includes(today) ? 1 : 0;
  let out = k.fadeNote?.day===today ? `<div class="note fadenote"><strong>${k.fadeNote.n} old star${k.fadeNote.n===1?"":"s"} faded away</strong>Stars last ${k.fadeDays} Daily Quest days. Spend them sooner next time!</div>` : "";
  const soon = (k.starBatches||[]).map(x => ({n:x.n, r:k.fadeDays - wlAfter(k, x.day) - (x.day < today ? didToday : 0)})).filter(x => x.r <= 2 && x.n > 0);
  if (soon.length){
    const r = Math.min(...soon.map(x => x.r)), n = soon.filter(x => x.r===r).reduce((a,x) => a + x.n, 0);
    const when = r <= 0 ? "tonight" : r === 1 ? (didToday ? "after your next quest" : "after today's quest") : "in 2 Daily Quest days";
    out += `<div class="note fadewarn"><strong>⏳ ${n} of your stars will fade ${when}</strong>Spend them in the dragon shop before they fade away!</div>`;
  }
  return out;
}
let GID = 0;

function dragonSVG(look, px){
  const L = Object.assign({}, DEFAULT_LOOK(null), look||{});
  let c = DCOLORS[L.color] || DCOLORS.green; const g = "g"+(++GID);
  const INK = "#1d2340";
  const mirror = s => `${s}<g transform="translate(240,0) scale(-1,1)">${s}</g>`;
  let defs = "", out = "";
  if (c.grad){ defs += `<linearGradient id="${g}c" gradientUnits="userSpaceOnUse" x1="40" y1="20" x2="200" y2="220">${c.grad.map(([o,col])=>`<stop offset="${o}" stop-color="${col}"/>`).join("")}</linearGradient>`; c = Object.assign({}, c, {m:`url(#${g}c)`}); }
  // background
  const bgs = {
    plain:`<rect width="240" height="240" rx="30" fill="#f4f8ff"/>`,
    sky:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7cc8ff"/><stop offset="1" stop-color="#d9f1ff"/></linearGradient>`,
    sunset:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff8a5c"/><stop offset=".6" stop-color="#ffc36b"/><stop offset="1" stop-color="#ffe7b0"/></linearGradient>`,
    forest:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#bff0d0"/><stop offset="1" stop-color="#8fd6a6"/></linearGradient>`,
    cave:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3b2a6b"/><stop offset="1" stop-color="#5b3f9e"/></linearGradient>`,
    night:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#141b44"/><stop offset="1" stop-color="#2d3a86"/></linearGradient>`,
    snow:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#9db9d9"/><stop offset=".65" stop-color="#d6e6f5"/><stop offset="1" stop-color="#f4f9ff"/></linearGradient>`,
    beach:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7fd4ff"/><stop offset=".6" stop-color="#d8f3ff"/><stop offset="1" stop-color="#f6e2b4"/></linearGradient>`,
    candy:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffc6e6"/><stop offset="1" stop-color="#fff0f8"/></linearGradient>`,
    space:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#090a26"/><stop offset="1" stop-color="#2b1b63"/></linearGradient>`,
    cabin:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b9794a"/><stop offset="1" stop-color="#8d5632"/></linearGradient>`,
    throne:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4b3380"/><stop offset="1" stop-color="#2d1f55"/></linearGradient>`,
    xmastree:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8a2f3b"/><stop offset="1" stop-color="#5a1f2b"/></linearGradient>`,
    northpole:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0b1440"/><stop offset=".6" stop-color="#2b2a78"/><stop offset="1" stop-color="#4b3f8c"/></linearGradient>`,
    volcano:`<linearGradient id="${g}s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff7b54"/><stop offset="1" stop-color="#5a2330"/></linearGradient>`,
  };
  if (L.bg !== "plain" && bgs[L.bg]){ defs += bgs[L.bg]; out += `<rect width="240" height="240" rx="30" fill="url(#${g}s)"/>`; } else out += bgs.plain;
  if (L.bg==="sky") out += `<g fill="#fff" opacity=".9"><ellipse cx="45" cy="45" rx="26" ry="12"/><ellipse cx="62" cy="38" rx="18" ry="12"/><ellipse cx="190" cy="62" rx="24" ry="10"/><ellipse cx="204" cy="55" rx="14" ry="10"/></g>`;
  if (L.bg==="sunset") out += `<circle cx="190" cy="70" r="26" fill="#fff3c4" opacity=".9"/>`;
  if (L.bg==="forest") out += `<g fill="#2e8f4c"><path d="M20 200 L42 120 L64 200Z"/><path d="M176 200 L200 110 L224 200Z"/></g><g fill="#7a4a2a"><rect x="38" y="198" width="8" height="18"/><rect x="196" y="198" width="8" height="18"/></g>`;
  if (L.bg==="cave") out += `<g><path d="M25 215 L35 170 L45 215Z" fill="#7ef0ff"/><path d="M40 215 L52 185 L62 215Z" fill="#ff8fe0"/><path d="M190 215 L202 160 L214 215Z" fill="#a4ff9c"/><path d="M60 0 L68 30 L76 0Z" fill="#8a6fd1"/><path d="M170 0 L180 40 L190 0Z" fill="#8a6fd1"/></g>`;
  if (L.bg==="night") out += `<g fill="#fff">${[[30,40],[70,25],[200,35],[215,90],[25,110],[180,20],[110,18]].map(([x,y],i)=>`<circle cx="${x}" cy="${y}" r="${i%2?2:3}"/>`).join("")}<circle cx="195" cy="60" r="14" fill="#fff6c9"/></g>`;
  if (L.bg==="snow") out += `<path d="M0 190 Q60 168 120 184 Q180 198 240 176 L240 240 L0 240Z" fill="#fff"/><path d="M0 206 Q70 192 130 204 Q190 214 240 198 L240 240 L0 240Z" fill="#eaf3fc"/><g><path d="M20 176 L38 120 L56 176Z" fill="#3f7a64"/><path d="M26 150 L38 118 L50 150Z" fill="#fff"/><path d="M182 172 L202 108 L222 172Z" fill="#3f7a64"/><path d="M189 144 L202 106 L215 144Z" fill="#fff"/><rect x="35" y="174" width="6" height="10" fill="#6b4a33"/><rect x="199" y="170" width="6" height="10" fill="#6b4a33"/></g><g fill="#fff">${[[30,30,3],[75,50,2.5],[110,22,2],[150,44,3],[205,28,2.5],[225,70,2],[50,85,2],[185,88,3],[130,70,2],[15,120,2.5],[228,125,2.5],[95,100,2]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g>`;
  if (L.bg==="beach") out += `<circle cx="196" cy="48" r="20" fill="#fff0a0"/><path d="M0 150 Q40 142 80 150 T160 150 T240 150 L240 188 L0 188Z" fill="#4fb8e8"/><path d="M0 160 Q30 154 60 160 T120 160 T180 160 T240 160" stroke="#fff" stroke-width="3" fill="none" opacity=".7"/><path d="M0 186 Q120 176 240 186 L240 240 L0 240Z" fill="#f6dfa8"/><path d="M40 190 Q36 150 46 112" stroke="#8a5a35" stroke-width="7" fill="none" stroke-linecap="round"/><g fill="#2fa65a"><path d="M46 112 Q22 100 8 116 Q28 108 46 114Z"/><path d="M46 112 Q30 88 10 92 Q32 94 46 112Z"/><path d="M46 112 Q62 92 84 98 Q62 100 46 112Z"/><path d="M46 112 Q70 108 86 124 Q66 114 46 114Z"/></g><circle cx="44" cy="116" r="4" fill="#8a5a35"/><path d="M196 208 q8 -10 16 0 z" fill="#ff9bb0" stroke="#e0708a" stroke-width="1.5"/>`;
  if (L.bg==="candy") out += `<g><rect x="30" y="100" width="5" height="100" rx="2.5" fill="#fff" stroke="#e2c4d4" stroke-width="1.5"/><circle cx="32.5" cy="92" r="22" fill="#ff7ab8"/><circle cx="32.5" cy="92" r="15" fill="#fff"/><circle cx="32.5" cy="92" r="9" fill="#ff7ab8"/><circle cx="32.5" cy="92" r="3.5" fill="#fff"/><rect x="204" y="86" width="5" height="116" rx="2.5" fill="#fff" stroke="#e2c4d4" stroke-width="1.5"/><circle cx="206.5" cy="78" r="22" fill="#7ad8ff"/><circle cx="206.5" cy="78" r="15" fill="#fff"/><circle cx="206.5" cy="78" r="9" fill="#7ad8ff"/><circle cx="206.5" cy="78" r="3.5" fill="#fff"/></g><path d="M0 196 Q60 184 120 194 Q180 204 240 190 L240 240 L0 240Z" fill="#ffd9ec"/><g>${[[20,30,"#ffe14d"],[70,18,"#7ad8ff"],[120,32,"#ff7ab8"],[168,16,"#9a6bff"],[222,34,"#4cd37b"],[90,60,"#ff7ab8"],[152,58,"#ffe14d"],[40,150,"#9a6bff"],[188,150,"#ff7ab8"]].map(([x,y,col],i)=>`<rect x="${x}" y="${y}" width="9" height="3.5" rx="1.7" fill="${col}" transform="rotate(${i*37} ${x} ${y})"/>`).join("")}</g>`;
  if (L.bg==="space") out += `<g fill="#fff">${[[24,30,2],[60,60,1.5],[90,22,2.2],[150,40,1.6],[120,70,1.4],[30,120,1.8],[214,120,2],[180,26,1.6],[70,140,1.4],[226,170,1.6]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g><circle cx="190" cy="56" r="24" fill="#ff9f5a"/><path d="M168 52 Q190 64 212 50" stroke="#ffd3a8" stroke-width="5" fill="none"/><ellipse cx="190" cy="58" rx="40" ry="9" fill="none" stroke="#ffe1b8" stroke-width="3" transform="rotate(-18 190 58)"/><circle cx="44" cy="52" r="11" fill="#cfd6ee"/><circle cx="40" cy="49" r="2.4" fill="#aab3d6"/><circle cx="49" cy="56" r="1.8" fill="#aab3d6"/><path d="M0 200 Q60 186 120 196 Q180 206 240 192 L240 240 L0 240Z" fill="#8f94b8"/><ellipse cx="40" cy="214" rx="14" ry="4" fill="#767ca3"/><ellipse cx="200" cy="218" rx="10" ry="3" fill="#767ca3"/>`;
  if (L.bg==="cabin") out += `<g stroke="#7a4a2a" stroke-width="2" opacity=".5"><path d="M0 40 H240 M0 80 H240 M0 120 H240 M0 160 H240"/></g><rect x="22" y="34" width="62" height="56" rx="5" fill="#243a73" stroke="#5b3720" stroke-width="5"/><path d="M53 34 V90 M22 62 H84" stroke="#5b3720" stroke-width="4"/><g fill="#fff"><circle cx="34" cy="46" r="2"/><circle cx="68" cy="52" r="2.2"/><circle cx="42" cy="76" r="2"/><circle cx="70" cy="78" r="1.8"/></g><path d="M0 24 Q60 40 120 24 T240 24" stroke="#4a2c18" stroke-width="2" fill="none"/><g>${[20,50,80,110,140,170,200,228].map((x,i)=>`<circle cx="${x}" cy="${i%2?36:31}" r="4.5" fill="${["#ffd86b","#ff7a7a","#8fe9a0","#8fd0ff"][i%4]}"/>`).join("")}</g><path d="M0 196 H240 V240 H0Z" fill="#6b4126"/><path d="M0 196 H240" stroke="#4e2e1a" stroke-width="3"/><ellipse cx="120" cy="222" rx="96" ry="14" fill="#c8453f"/><ellipse cx="120" cy="222" rx="80" ry="10" fill="none" stroke="#f3d9a0" stroke-width="2"/>`;
  if (L.bg==="throne") out += `<g fill="#6e6a86" opacity=".35">${[0,48,96,144,192].map(x=>`<rect x="${x+2}" y="2" width="44" height="26" rx="2"/><rect x="${x+26}" y="32" width="44" height="26" rx="2"/>`).join("")}</g><path d="M22 0 H62 V100 L42 86 L22 100Z" fill="#d6304a"/><circle cx="42" cy="40" r="9" fill="#ffc23d"/><path d="M178 0 H218 V100 L198 86 L178 100Z" fill="#d6304a"/><circle cx="198" cy="40" r="9" fill="#ffc23d"/><path d="M78 190 V40 Q78 14 120 14 Q162 14 162 40 V190Z" fill="#b8213a" stroke="#ffc23d" stroke-width="5"/><path d="M90 186 V44 Q90 26 120 26 Q150 26 150 44 V186" fill="none" stroke="#e24a62" stroke-width="3" opacity=".6"/><circle cx="120" cy="14" r="7" fill="#ffc23d"/><rect x="64" y="136" width="18" height="58" rx="6" fill="#8e1830" stroke="#ffc23d" stroke-width="3"/><rect x="158" y="136" width="18" height="58" rx="6" fill="#8e1830" stroke="#ffc23d" stroke-width="3"/><path d="M0 196 H240 V240 H0Z" fill="#4c4668"/><path d="M92 240 L100 196 H140 L148 240Z" fill="#c8283c"/><path d="M96 240 L102 196 M144 240 L138 196" stroke="#ffc23d" stroke-width="2"/>`;
  if (L.bg==="xmastree") out += `<rect x="150" y="34" width="62" height="50" rx="4" fill="#1d2a5a" stroke="#f3e6c8" stroke-width="5"/><path d="M181 34 V84 M150 59 H212" stroke="#f3e6c8" stroke-width="3"/><g fill="#fff">${[[162,46],[196,50],[170,70],[200,72],[184,42]].map(([x,y])=>`<circle cx="${x}" cy="${y}" r="1.8"/>`).join("")}</g><path d="M0 12 Q60 36 120 16 T240 12" stroke="#2f9e5b" stroke-width="7" fill="none" stroke-linecap="round"/><g>${[[28,24,"#ffc23d"],[62,30,"#ff5a5f"],[96,26,"#3d8bff"],[132,16,"#ffc23d"],[166,22,"#ff5a5f"],[200,28,"#3d8bff"],[228,18,"#ffc23d"]].map(([x,y,c])=>`<circle cx="${x}" cy="${y}" r="4.5" fill="${c}"/>`).join("")}</g><path d="M0 196 H240 V240 H0Z" fill="#6b4126"/><path d="M0 196 H240" stroke="#4e2e1a" stroke-width="3"/><rect x="38" y="176" width="10" height="16" fill="#7a4a2a"/><path d="M43 92 L26 126 H60Z" fill="#2f9e5b"/><path d="M43 110 L20 150 H66Z" fill="#1f7a4d"/><path d="M43 130 L14 178 H72Z" fill="#2f9e5b"/><polygon points="43,82 45.5,89 53,89 47,93.5 49,101 43,96.5 37,101 39,93.5 33,89 40.5,89" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/><g>${[[34,128,"#ff5a5f"],[52,142,"#ffc23d"],[28,162,"#3d8bff"],[58,166,"#ff5a5f"],[42,150,"#9a6bff"],[44,116,"#ffc23d"],[36,106,"#ff5a5f"]].map(([x,y,c])=>`<circle cx="${x}" cy="${y}" r="3.6" fill="${c}"/>`).join("")}</g><rect x="190" y="188" width="26" height="20" fill="#d6304a"/><path d="M203 188 V208 M190 198 H216" stroke="#fff" stroke-width="3"/><rect x="172" y="196" width="18" height="12" fill="#ffc23d"/><path d="M181 196 V208 M172 202 H190" stroke="#d6304a" stroke-width="3"/>`;
  if (L.bg==="northpole") out += `<g fill="#fff">${[[20,20,1.6],[60,40,1.3],[100,16,1.8],[150,30,1.4],[190,18,1.6],[224,44,1.4],[40,70,1.2],[120,60,1.2],[210,90,1.3]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g><path d="M0 76 Q60 34 120 64 T240 44 L240 84 Q180 104 120 88 T0 104Z" fill="#4cf0a8" opacity=".25"/><path d="M0 96 Q70 66 130 90 T240 74 L240 98 Q180 116 120 106 T0 118Z" fill="#ff8fe0" opacity=".18"/><path d="M0 190 Q60 176 120 188 Q180 198 240 184 L240 240 L0 240Z" fill="#f4f9ff"/><path d="M0 210 Q70 198 130 208 Q190 216 240 202 L240 240 L0 240Z" fill="#dbe8f7"/><rect x="204" y="98" width="8" height="94" fill="#fff"/>${[0,1,2,3,4,5].map(i=>`<path d="M204 ${102+i*15} L212 ${110+i*15} L212 ${116+i*15} L204 ${108+i*15}Z" fill="#d6304a"/>`).join("")}<rect x="184" y="68" width="48" height="26" rx="4" fill="#7a4a2a" stroke="#fff" stroke-width="2"/><text x="208" y="79" font-size="8" font-weight="800" text-anchor="middle" fill="#fff" font-family="Arial, sans-serif">NORTH</text><text x="208" y="89" font-size="8" font-weight="800" text-anchor="middle" fill="#fff" font-family="Arial, sans-serif">POLE</text><rect x="16" y="136" width="42" height="42" fill="#b5503f"/><path d="M10 138 L37 108 L64 138Z" fill="#f4f9ff" stroke="#dbe8f7" stroke-width="2"/><rect x="22" y="148" width="11" height="11" fill="#ffe27a"/><rect x="41" y="148" width="11" height="11" fill="#ffe27a"/><rect x="31" y="162" width="12" height="16" fill="#6b4126"/><rect x="48" y="112" width="7" height="14" fill="#8a3f33"/>`;
  if (L.bg==="volcano") out += `<path d="M0 240 L60 150 L85 160 L100 140 L130 240Z" fill="#3a1820"/><path d="M84 160 Q92 150 100 140 L96 150 Z" fill="#ffb347"/><g fill="#ffb347" opacity=".8"><circle cx="92" cy="120" r="5"/><circle cx="104" cy="104" r="3"/></g>`;
  // ground shadow
  if (L.magic==="aura"){ defs += `<radialGradient id="${g}a"><stop offset=".45" stop-color="#fff6a8" stop-opacity=".95"/><stop offset=".75" stop-color="#ff9df0" stop-opacity=".45"/><stop offset="1" stop-color="#9a6bff" stop-opacity="0"/></radialGradient>`; out += `<circle cx="120" cy="130" r="112" fill="url(#${g}a)"/>`; }
  out += `<ellipse cx="120" cy="214" rx="66" ry="9" fill="#000" opacity=".12"/>`;
  // cape behind
  if (L.neck==="cape") out += `<path d="M76 126 Q120 146 164 126 L204 214 Q120 232 36 214Z" fill="#e23d55"/><path d="M76 126 Q120 146 164 126 L170 140 Q120 160 70 140Z" fill="#b82a40"/>`;
  // tail
  out += `<path d="M160 180 Q212 196 206 140" stroke="${c.m}" stroke-width="18" fill="none" stroke-linecap="round"/><path d="M196 140 L206 116 L218 142Z" fill="${c.d}"/>`;
  if (L.magic==="flametail") out += `<path d="M206 146 Q186 120 204 96 Q206 110 214 104 Q212 92 222 84 Q230 112 218 140Z" fill="#ff7a2f"/><path d="M207 142 Q196 124 207 110 Q210 120 216 116 Q220 130 214 142Z" fill="#ffd23f"/>`;
  if (L.magic==="frosttail") out += `<g fill="#bdeeff" stroke="#5fb8e0" stroke-width="2"><path d="M206 136 L206 98 L212 112 L206 136Z"/><path d="M206 132 L186 106 L198 112Z"/><path d="M208 132 L228 106 L216 112Z"/></g><g fill="#fff"><circle cx="196" cy="96" r="2"/><circle cx="222" cy="94" r="2"/><circle cx="210" cy="86" r="1.6"/></g>`;
  // wings
  const W = {
    small:`<path d="M88 138 L54 108 L62 132 L48 146 Z" fill="${c.d}"/>`,
    bat:`<path d="M90 142 L24 78 L34 112 L12 116 L32 138 L16 154 L60 150 Z" fill="${c.d}"/><path d="M90 142 L24 78 M90 142 L12 116 M90 142 L16 154" stroke="${c.m}" stroke-width="3"/>`,
    feather:`<g fill="#fff" stroke="#d7dce8" stroke-width="2"><ellipse cx="60" cy="112" rx="34" ry="11" transform="rotate(-35 60 112)"/><ellipse cx="54" cy="130" rx="32" ry="10" transform="rotate(-15 54 130)"/><ellipse cx="58" cy="146" rx="28" ry="9" transform="rotate(5 58 146)"/></g>`,
    butterfly:`<ellipse cx="56" cy="112" rx="30" ry="24" fill="#ff8fc7"/><ellipse cx="62" cy="152" rx="20" ry="16" fill="#9a6bff"/><circle cx="52" cy="108" r="7" fill="#fff" opacity=".8"/><circle cx="60" cy="152" r="5" fill="#fff" opacity=".8"/>`,
    fire:`<path d="M92 140 Q40 140 30 90 Q50 108 54 96 Q62 118 70 100 Q74 122 92 128Z" fill="#ff7a2f"/><path d="M90 138 Q56 134 48 108 Q62 120 66 110 Q72 126 90 130Z" fill="#ffd23f"/>`,
  };
  if (W[L.wings]) out += mirror(W[L.wings]);
  const SPECK = {small:[[70,127,2.4],[61,121,1.8],[76,135,2],[58,139,1.8],[66,134,1.5]], bat:[[38,98,2.6],[52,116,2.2],[28,126,2],[62,134,2.4],[44,140,2],[72,126,1.8],[34,112,1.6],[56,104,1.6],[80,138,1.8],[24,140,1.6]]};
  if (c.speckle && SPECK[L.wings]) out += mirror(`<g fill="#fff">${SPECK[L.wings].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g>`);
  // feet, body, belly, arms
  out += `<ellipse cx="94" cy="206" rx="19" ry="10" fill="${c.d}"/><ellipse cx="146" cy="206" rx="19" ry="10" fill="${c.d}"/>`;
  out += `<ellipse cx="120" cy="166" rx="52" ry="45" fill="${c.m}"/><ellipse cx="120" cy="174" rx="32" ry="32" fill="${c.b}"/>`;
  out += `<g stroke="${c.d}" stroke-width="3" fill="none" opacity=".25" stroke-linecap="round"><path d="M98 160 Q120 166 142 160"/><path d="M95 176 Q120 182 145 176"/><path d="M99 192 Q120 198 141 192"/></g>`;
  if (L.color==="galaxy") out += `<g fill="#fff" opacity=".85">${[[102,150,1.6],[138,156,1.4],[112,196,1.8],[132,190,1.3],[96,184,1.2],[148,176,1.5],[118,160,1.2]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g>`;
  if (L.magic==="glow") out += `<g fill="none" stroke-linecap="round"><g stroke="#7ff3ff" stroke-width="9" opacity=".35"><path d="M98 160 Q120 166 142 160"/><path d="M95 176 Q120 182 145 176"/><path d="M99 192 Q120 198 141 192"/></g><g stroke="#3fe0f0" stroke-width="3.5"><path d="M98 160 Q120 166 142 160"/><path d="M95 176 Q120 182 145 176"/><path d="M99 192 Q120 198 141 192"/></g></g>`;
  if (L.magic==="stars"){ const st=(x,y,r)=>{let s="";for(let i=0;i<10;i++){const a=i*Math.PI/5-Math.PI/2,rr=i%2?r*.45:r;s+=`${(x+Math.cos(a)*rr).toFixed(1)},${(y+Math.sin(a)*rr).toFixed(1)} `;}return `<polygon points="${s}"/>`;}; out += `<g fill="#ffe066" stroke="#e0a100" stroke-width="1">${[[84,148,9],[156,148,9],[90,188,7.5],[150,188,7.5],[76,169,6],[164,169,6],[120,140,6]].map(([x,y,r])=>st(x,y,r)).join("")}</g>`; }
  if (L.magic==="snowfall") out += `<g fill="#fff" stroke="#cfe0f5" stroke-width=".8">${[[24,30,3],[58,60,2.4],[18,96,2.6],[34,140,2.2],[208,40,3],[220,84,2.4],[196,120,2.6],[226,150,2.2],[160,16,2.6],[70,14,2.4],[104,34,1.8],[150,52,1.8],[12,170,2.4],[228,196,2.6]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g><g stroke="#fff" stroke-width="1.4" stroke-linecap="round">${[[40,46],[200,64],[26,118],[214,170]].map(([x,y])=>`<path d="M${x-4} ${y}H${x+4}M${x} ${y-4}V${y+4}M${x-3} ${y-3}L${x+3} ${y+3}M${x+3} ${y-3}L${x-3} ${y+3}"/>`).join("")}</g>`;
  if (L.magic==="xmaslights") out += `<path d="M62 150 Q76 170 96 168 Q120 176 144 168 Q164 170 178 150" stroke="#2f6e47" stroke-width="2.4" fill="none"/><g>${[[66,157,"#ff5a5f"],[80,168,"#ffc23d"],[98,169,"#3d8bff"],[118,175,"#2fdc7a"],[138,169,"#ff5a5f"],[156,167,"#ffc23d"],[174,155,"#3d8bff"]].map(([x,y,c])=>`<circle cx="${x}" cy="${y}" r="9" fill="${c}" opacity=".25"/><ellipse cx="${x}" cy="${y+2}" rx="3.6" ry="5" fill="${c}" stroke="#2f6e47" stroke-width=".8"/>`).join("")}</g>`;
  if (L.outfit==="armor") out += `<path d="M90 140 Q120 132 150 140 L156 180 Q120 200 84 180Z" fill="#cfd7e8" stroke="#7d89a8" stroke-width="2.5"/><path d="M120 136 V194" stroke="#9aa6c4" stroke-width="2"/><path d="M120 150 L130 164 L120 178 L110 164Z" fill="#ffc23d" stroke="#d38f00" stroke-width="2"/><path d="M86 182 Q120 200 154 182 L152 192 Q120 210 88 192Z" fill="#8e5a35" stroke="#5b3720" stroke-width="2"/><rect x="112" y="190" width="16" height="9" rx="2" fill="#ffc23d" stroke="#d38f00" stroke-width="1.5"/><g fill="#b4bfd4" stroke="#7d89a8" stroke-width="2"><ellipse cx="84" cy="140" rx="13" ry="9" transform="rotate(-20 84 140)"/><ellipse cx="156" cy="140" rx="13" ry="9" transform="rotate(20 156 140)"/></g><path d="M100 146 Q108 142 112 150" stroke="#fff" stroke-width="2.5" fill="none" opacity=".7" stroke-linecap="round"/>`;
  if (L.outfit==="gown") out += `<path d="M96 138 Q120 148 144 138 L150 160 Q120 170 90 160Z" fill="#ff9bd2" stroke="#d65b98" stroke-width="2"/><path d="M90 158 Q120 170 150 158 L176 206 Q120 222 64 206Z" fill="#ffb8e0" stroke="#d65b98" stroke-width="2"/><path d="M80 190 Q120 206 160 190" stroke="#fff" stroke-width="3" fill="none" opacity=".7"/><path d="M74 204 Q120 218 166 204" stroke="#fff" stroke-width="2.5" fill="none" opacity=".6" stroke-dasharray="1 7" stroke-linecap="round"/><path d="M90 160 Q120 172 150 160" stroke="#9a6bff" stroke-width="5" fill="none"/><g fill="#fff6a8" stroke="#e0a100" stroke-width="1">${[[104,184],[134,192],[120,176],[150,198],[90,196]].map(([x,y])=>`<path d="M${x} ${y-5} L${x+2} ${y-1} L${x+6} ${y} L${x+2} ${y+2} L${x} ${y+6} L${x-2} ${y+2} L${x-6} ${y} L${x-2} ${y-1}Z"/>`).join("")}</g><circle cx="120" cy="164" r="5" fill="#ffd86b" stroke="#e0a100" stroke-width="1.5"/>`;
  if (L.outfit==="santasuit") out += `<path d="M88 138 Q120 130 152 138 L158 184 Q120 200 82 184Z" fill="#d6304a" stroke="#8f1a2c" stroke-width="2.5"/><path d="M114 134 H126 V196 H114Z" fill="#fff" stroke="#e1e7f2" stroke-width="1.5"/><path d="M82 184 Q120 200 158 184 L157 196 Q120 212 83 196Z" fill="#fff" stroke="#e1e7f2" stroke-width="1.5"/><rect x="100" y="171" width="40" height="8" fill="#1b1c22"/><rect x="113" y="169" width="14" height="12" rx="2" fill="#ffc23d" stroke="#d38f00" stroke-width="1.5"/><rect x="117" y="173" width="6" height="4" fill="#1b1c22"/><circle cx="120" cy="148" r="2.4" fill="#1b1c22"/><circle cx="120" cy="158" r="2.4" fill="#1b1c22"/>`;
  if (L.outfit==="elfoutfit") out += `<path d="M88 138 Q120 130 152 138 L158 184 Q120 200 82 184Z" fill="#2f9e5b" stroke="#1d6b3e" stroke-width="2.5"/><path d="M92 136 L120 152 L148 136" stroke="#d6304a" stroke-width="5" fill="none"/><path d="M82 184 L90 194 L98 184 L106 194 L114 184 L122 194 L130 184 L138 194 L146 184 L154 194 L158 184Z" fill="#d6304a" stroke="#8f1a2c" stroke-width="1.5" stroke-linejoin="round"/><rect x="86" y="170" width="68" height="7" fill="#7a4a2a"/><rect x="113" y="168" width="14" height="11" rx="2" fill="#ffc23d" stroke="#d38f00" stroke-width="1.5"/><circle cx="104" cy="152" r="3" fill="#ffc23d"/><circle cx="136" cy="152" r="3" fill="#ffc23d"/>`;
  if (L.bag==="rainbowbag") out += `<g fill="none" stroke-linecap="round"><path d="M86 124 C112 136 140 158 158 182" stroke="#ff5a5f" stroke-width="2.2" transform="translate(-2.2,.4)"/><path d="M86 124 C112 136 140 158 158 182" stroke="#ffe14d" stroke-width="2.2"/><path d="M86 124 C112 136 140 158 158 182" stroke="#3d9bff" stroke-width="2.2" transform="translate(2.2,-.4)"/></g><path d="M146 180 L180 180 Q184 180 183 185 L180 203 Q179 207 175 207 L152 207 Q148 207 147 203 L144 185 Q143 180 146 180Z" fill="#ffe14d" stroke="#d6a900" stroke-width="2"/><path d="M144.5 190 L182.5 190" stroke="#ff5a5f" stroke-width="5"/><path d="M146 197 L181.5 197" stroke="#3d9bff" stroke-width="5"/><circle cx="163" cy="185" r="3" fill="#9a6bff"/>`;
  if (L.bag==="blackpurse") out += `<path d="M86 124 C112 136 140 158 158 182" stroke="#1b1c22" stroke-width="5" fill="none" stroke-linecap="round"/><path d="M86 124 C112 136 140 158 158 182" stroke="#3a3c46" stroke-width="1.5" fill="none" stroke-linecap="round"/><path d="M146 178 L182 178 Q186 178 185 184 L182 204 Q181 208 176 208 L152 208 Q147 208 146 204 L143 184 Q142 178 146 178Z" fill="#23242b" stroke="#0e0f13" stroke-width="2"/><path d="M144 186 L184 186" stroke="#3a3c46" stroke-width="2"/><rect x="160" y="183" width="9" height="7" rx="2" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/><path d="M150 194 Q154 190 156 200" stroke="#fff" stroke-width="2" fill="none" opacity=".25" stroke-linecap="round"/>`;
  if (L.bag==="giftsack") out += `<path d="M86 124 C112 136 140 158 158 182" stroke="#8a5a35" stroke-width="4" fill="none" stroke-linecap="round"/><path d="M146 176 Q140 196 148 208 L180 208 Q188 196 182 176 Q164 170 146 176Z" fill="#d6304a" stroke="#8f1a2c" stroke-width="2"/><path d="M146 176 Q164 184 182 176 Q184 170 164 168 Q144 170 146 176Z" fill="#fff" stroke="#e1e7f2" stroke-width="1.5"/><path d="M164 162 L156 170 M164 162 L172 170" stroke="#2f9e5b" stroke-width="4" stroke-linecap="round"/><rect x="158" y="190" width="12" height="10" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/><path d="M164 190 V200" stroke="#d6304a" stroke-width="2"/>`;
  out += mirror(`<ellipse cx="74" cy="164" rx="10" ry="17" transform="rotate(-28 74 164)" fill="${c.m}" stroke="${c.d}" stroke-width="3"/>`);
  // neck items
  if (L.neck==="scarf") out += `<path d="M80 128 Q120 146 160 128 L160 142 Q120 160 80 142Z" fill="#e23d55"/><path d="M92 134 L96 150 M110 138 L112 154 M128 138 L128 154 M146 134 L144 150" stroke="#fff" stroke-width="5"/><path d="M140 144 L150 182 L134 182 L130 148Z" fill="#e23d55"/>`;
  if (L.neck==="bowtie") out += `<path d="M120 138 L98 126 L98 150Z M120 138 L142 126 L142 150Z" fill="#3d8bff"/><circle cx="120" cy="138" r="6" fill="#2a63c0"/>`;
  if (L.neck==="necklace") out += `<path d="M86 130 Q120 152 154 130" stroke="#ffc23d" stroke-width="4" fill="none"/><path d="M120 146 L128 156 L120 168 L112 156Z" fill="#00b5c8" stroke="#fff" stroke-width="2"/>`;
  if (L.neck==="pearls") out += Array.from({length:11},(_,i)=>{ const t=i/10, x=(1-t)*(1-t)*84+2*(1-t)*t*120+t*t*156, y=(1-t)*(1-t)*129+2*(1-t)*t*154+t*t*129; return `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${i===5?4.4:3.4}" fill="#fff" stroke="#cfc6dc" stroke-width="1.2"/>`; }).join("");
  if (L.neck==="cape") out += `<circle cx="120" cy="140" r="7" fill="#ffc23d"/>`;
  if (L.neck==="candyscarf") out += `<path d="M80 128 Q120 146 160 128 L160 142 Q120 160 80 142Z" fill="#fff"/><g stroke="#d6304a" stroke-width="5">${[88,100,112,124,136,148].map(x=>`<path d="M${x} ${x<120?131+(120-x)*.1:131+(x-120)*-.1} l4 ${14}"/>`).join("")}</g><path d="M140 144 L150 182 L134 182 L130 148Z" fill="#fff"/><path d="M143 150 L147 168 M139 160 L146 176" stroke="#d6304a" stroke-width="5"/>`;
  if (L.neck==="bells") out += `<path d="M82 129 Q120 150 158 129" stroke="#2f9e5b" stroke-width="5" fill="none"/><path d="M82 129 Q120 150 158 129" stroke="#d6304a" stroke-width="2" stroke-dasharray="4 6" fill="none"/><circle cx="120" cy="150" r="8" fill="#ffc23d" stroke="#d38f00" stroke-width="2"/><path d="M112 150 H128" stroke="#d38f00" stroke-width="1.6"/><circle cx="120" cy="155" r="1.8" fill="#8a5a00"/><circle cx="100" cy="144" r="4" fill="#ffc23d" stroke="#d38f00" stroke-width="1.4"/><circle cx="140" cy="144" r="4" fill="#ffc23d" stroke="#d38f00" stroke-width="1.4"/>`;
  if (L.pal==="baby") out += `<path d="M53 208 Q72 216 68 198" stroke="${c.m}" stroke-width="7" fill="none" stroke-linecap="round"/><path d="M28 192 L16 180 L26 200Z" fill="${c.d}"/><ellipse cx="40" cy="201" rx="15" ry="13" fill="${c.m}"/><ellipse cx="40" cy="205" rx="9" ry="8" fill="${c.b}"/><ellipse cx="31" cy="213" rx="6.5" ry="3.5" fill="${c.d}"/><ellipse cx="49" cy="213" rx="6.5" ry="3.5" fill="${c.d}"/><circle cx="40" cy="183" r="13" fill="${c.m}"/><path d="M31 174 L33 165 L38 172Z M49 174 L47 165 L42 172Z" fill="${c.b}" stroke="${c.d}" stroke-width="1.2"/><circle cx="34.5" cy="182" r="3" fill="#fff"/><circle cx="45.5" cy="182" r="3" fill="#fff"/><circle cx="35" cy="183" r="1.8" fill="${INK}"/><circle cx="46" cy="183" r="1.8" fill="${INK}"/><circle cx="31" cy="188" r="2.4" fill="#ff8fa3" opacity=".6"/><circle cx="49" cy="188" r="2.4" fill="#ff8fa3" opacity=".6"/><path d="M36 188 Q40 192 44 188" stroke="${INK}" stroke-width="1.8" fill="none" stroke-linecap="round"/>`;
  if (L.pal==="puppy") out += `<path d="M54 206 Q62 202 60 196" stroke="#e5c295" stroke-width="4" fill="none" stroke-linecap="round"/><ellipse cx="40" cy="203" rx="17" ry="11" fill="#e5c295"/><ellipse cx="30" cy="213" rx="6" ry="3.4" fill="#fff"/><ellipse cx="50" cy="213" rx="6" ry="3.4" fill="#fff"/><path d="M26 205 Q40 214 54 205" fill="#fff" opacity=".8"/><circle cx="40" cy="188" r="13" fill="#e5c295"/><ellipse cx="29" cy="182" rx="5" ry="8" fill="#8a5a35" transform="rotate(18 29 182)"/><ellipse cx="51" cy="182" rx="5" ry="8" fill="#8a5a35" transform="rotate(-18 51 182)"/><path d="M40 176 V186" stroke="#fff" stroke-width="5" stroke-linecap="round"/><ellipse cx="40" cy="194" rx="9" ry="6" fill="#f6e2c4"/><ellipse cx="40" cy="190.5" rx="3.6" ry="2.4" fill="#3a2a22"/><circle cx="34" cy="185" r="2.2" fill="${INK}"/><circle cx="46" cy="185" r="2.2" fill="${INK}"/><path d="M34 196 Q40 200 46 196" stroke="#3a2a22" stroke-width="1.5" fill="none" stroke-linecap="round"/><path d="M38 198 Q40 205 43 198Z" fill="#ff6f91"/>`;
  if (L.pal==="kitten") out += `<path d="M54 208 Q72 212 66 194 Q64 190 60 192" stroke="#f0a04b" stroke-width="5" fill="none" stroke-linecap="round"/><ellipse cx="40" cy="203" rx="14" ry="11" fill="#f0a04b"/><path d="M30 198 H34 M30 203 H35 M46 198 H50 M45 203 H50" stroke="#c97a2a" stroke-width="2" stroke-linecap="round"/><ellipse cx="32" cy="213" rx="6" ry="3.4" fill="#fff"/><ellipse cx="48" cy="213" rx="6" ry="3.4" fill="#fff"/><path d="M28 180 L30 164 L40 174Z M52 180 L50 164 L40 174Z" fill="#f0a04b"/><path d="M31 177 L32 169 L37 174Z M49 177 L48 169 L43 174Z" fill="#ffb8c4"/><circle cx="40" cy="186" r="13" fill="#f0a04b"/><path d="M40 174 V180 M34 175 L35 180 M46 175 L45 180" stroke="#c97a2a" stroke-width="1.8" stroke-linecap="round"/><ellipse cx="34.5" cy="186" rx="2.6" ry="3.2" fill="#5bbf6b"/><ellipse cx="45.5" cy="186" rx="2.6" ry="3.2" fill="#5bbf6b"/><ellipse cx="34.5" cy="186" rx="1" ry="2.6" fill="${INK}"/><ellipse cx="45.5" cy="186" rx="1" ry="2.6" fill="${INK}"/><path d="M38 191 L42 191 L40 193.5Z" fill="#ff8fa3"/><path d="M40 193.5 Q37 197 34 195 M40 193.5 Q43 197 46 195" stroke="${INK}" stroke-width="1.2" fill="none"/><path d="M24 190 L32 191 M24 195 L32 194 M56 190 L48 191 M56 195 L48 194" stroke="#fff" stroke-width="1" opacity=".9"/>`;
  if (L.pal==="elf") out += `<path d="M30 196 L26 214 M50 196 L54 214" stroke="#fff" stroke-width="6" stroke-linecap="round"/><path d="M30 196 L26 214 M50 196 L54 214" stroke="#2f9e5b" stroke-width="6" stroke-dasharray="2.6 5.2"/><path d="M30 196 L26 214 M50 196 L54 214" stroke="#d6304a" stroke-width="6" stroke-dasharray="2.6 5.2" stroke-dashoffset="-2.6"/><path d="M26 214 L21 217 M54 214 L59 217" stroke="#2f9e5b" stroke-width="5" stroke-linecap="round"/><path d="M28 184 H52 L54 200 H26Z" fill="#d6304a" stroke="#a81e32" stroke-width="1.2"/><g fill="#ffd0d6" opacity=".8"><circle cx="33" cy="190" r="1"/><circle cx="41" cy="194" r="1"/><circle cx="47" cy="189" r="1"/><circle cx="36" cy="197" r="1"/></g><path d="M22 186 Q18 194 26 196 Q30 192 28 188Z" fill="#ffe2c4" stroke="#e6b98f" stroke-width="1"/><path d="M58 186 Q62 194 54 196 Q50 192 52 188Z" fill="#ffe2c4" stroke="#e6b98f" stroke-width="1"/><circle cx="40" cy="176" r="11" fill="#ffd9b8" stroke="#e6b98f" stroke-width="1"/><path d="M29 174 L23 171 L30 180Z M51 174 L57 171 L50 180Z" fill="#ffd9b8" stroke="#e6b98f" stroke-width="1"/><path d="M30 172 Q40 164 50 172 Q46 168 40 169 Q34 168 30 172Z" fill="#8a5a35"/><circle cx="35.5" cy="176" r="2.2" fill="#3d8bff"/><circle cx="44.5" cy="176" r="2.2" fill="#3d8bff"/><circle cx="35.5" cy="176" r=".9" fill="${INK}"/><circle cx="44.5" cy="176" r=".9" fill="${INK}"/><path d="M36 182 Q40 185 44 182" stroke="#e03050" stroke-width="1.5" fill="none" stroke-linecap="round"/><circle cx="32" cy="180" r="1.8" fill="#ff8fa3" opacity=".6"/><circle cx="48" cy="180" r="1.8" fill="#ff8fa3" opacity=".6"/><path d="M29 186 Q40 193 51 186" stroke="#8f1a2c" stroke-width="4" fill="none" stroke-linecap="round"/><path d="M47 188 L50 198" stroke="#8f1a2c" stroke-width="4" stroke-linecap="round"/><circle cx="30.5" cy="173.5" r="2" fill="#8a5a35"/><circle cx="49.5" cy="173.5" r="2" fill="#8a5a35"/><path d="M29 170 Q30 158 42 157 Q52 158 52 170Z" fill="#2f9e5b"/><path d="M42 157 Q56 150 60 162 Q60 168 56 170" stroke="#d6304a" stroke-width="5" fill="none" stroke-linecap="round"/><circle cx="57" cy="171" r="2.6" fill="#ffc23d" stroke="#d38f00" stroke-width=".8"/><path d="M27 172 Q40 167 53 172 L53 169 Q40 163 27 169Z" fill="#fff" stroke="#e1e7f2" stroke-width="1"/>`;
  if (L.pal==="reindeer") out += `<path d="M54 204 Q60 202 58 198" stroke="#a8713f" stroke-width="4" fill="none" stroke-linecap="round"/><ellipse cx="40" cy="203" rx="16" ry="11" fill="#a8713f"/><ellipse cx="40" cy="207" rx="9" ry="6" fill="#e9cfa8"/><rect x="28" y="210" width="4" height="6" fill="#7d4e28"/><rect x="48" y="210" width="4" height="6" fill="#7d4e28"/><path d="M32 176 L28 162 M30 169 L23 167 M48 176 L52 162 M50 169 L57 167" stroke="#6b4126" stroke-width="3" fill="none" stroke-linecap="round"/><ellipse cx="29" cy="180" rx="4" ry="2.6" fill="#a8713f"/><ellipse cx="51" cy="180" rx="4" ry="2.6" fill="#a8713f"/><circle cx="40" cy="187" r="12" fill="#a8713f"/><ellipse cx="40" cy="194" rx="7" ry="5" fill="#e9cfa8"/><circle cx="40" cy="194" r="3.4" fill="#d6304a"/><circle cx="34" cy="185" r="2" fill="${INK}"/><circle cx="46" cy="185" r="2" fill="${INK}"/><circle cx="40" cy="204" r="3" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/>`;
  if (L.pal==="snowman") out += `<ellipse cx="40" cy="203" rx="14" ry="12" fill="#fff" stroke="#cfe0f5" stroke-width="1.5"/><circle cx="40" cy="183" r="10" fill="#fff" stroke="#cfe0f5" stroke-width="1.5"/><path d="M29 176 H51" stroke="#1b1c22" stroke-width="3"/><rect x="31" y="164" width="18" height="12" fill="#1b1c22"/><rect x="31" y="171" width="18" height="3" fill="#d6304a"/><circle cx="36" cy="182" r="1.6" fill="${INK}"/><circle cx="44" cy="182" r="1.6" fill="${INK}"/><path d="M40 185 L50 187 L40 188Z" fill="#ff8a2a"/><path d="M34 189 Q40 193 46 189" stroke="${INK}" stroke-width="1.2" fill="none"/><path d="M30 190 Q40 196 50 190 L50 194 Q40 200 30 194Z" fill="#2f9e5b"/><circle cx="40" cy="200" r="1.6" fill="#1b1c22"/><circle cx="40" cy="207" r="1.6" fill="#1b1c22"/><path d="M26 198 L16 190 M54 198 L64 190" stroke="#6b4126" stroke-width="2.4" stroke-linecap="round"/>`;
  if (L.pal==="gingerbread") out += `<g fill="#b9772f" stroke="#8a5420" stroke-width="1.6" stroke-linejoin="round"><circle cx="40" cy="182" r="11"/><path d="M30 194 H50 L64 190 L66 200 L50 204 L52 216 H44 L40 208 L36 216 H28 L30 204 L14 200 L16 190Z"/></g><path d="M28 194 Q40 198 52 194" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-dasharray="1 3"/><circle cx="36" cy="180" r="1.7" fill="#fff"/><circle cx="44" cy="180" r="1.7" fill="#fff"/><path d="M35 186 Q40 190 45 186" stroke="#fff" stroke-width="1.6" fill="none" stroke-linecap="round"/><circle cx="40" cy="199" r="2.2" fill="#d6304a"/><circle cx="40" cy="206" r="2.2" fill="#2f9e5b"/>`;
  // head
  if (L.magic==="crystals") out += `<g stroke="#5fb8e0" stroke-width="2"><path d="M100 56 L104 22 L114 52Z" fill="#9fe4ff"/><path d="M112 52 L120 8 L128 52Z" fill="#c9f2ff"/><path d="M126 52 L136 22 L140 56Z" fill="#9fe4ff"/></g><path d="M118 20 L121 14" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>`;
  else if (L.hat==="none" || L.hat==="bow" || L.hat==="headband") out += `<path d="M106 52 L112 32 L120 48 L128 32 L134 52Z" fill="${c.d}"/>`;
  const H = {
    nubs:`<path d="M90 62 Q88 44 98 40 Q102 52 104 60Z" fill="${c.b}" stroke="${c.d}" stroke-width="2"/>`,
    ram:`<path d="M96 60 Q70 54 74 36 Q80 20 96 28 Q104 36 92 42" stroke="#c99a6b" stroke-width="9" fill="none" stroke-linecap="round"/>`,
    antlers:`<path d="M98 56 L88 26 M91 36 L78 30 M89 30 L94 16" stroke="#8a5a35" stroke-width="6" fill="none" stroke-linecap="round"/>`,
    reindeer:`<path d="M98 56 L88 26 M91 36 L78 30 M89 30 L94 16" stroke="#8a5a35" stroke-width="6" fill="none" stroke-linecap="round"/><circle cx="94" cy="15" r="4.5" fill="#d6304a"/><circle cx="77" cy="30" r="4" fill="#ffc23d"/><circle cx="88" cy="24" r="3.5" fill="#2f9e5b"/>`,
  };
  if (H[L.horns]) out += mirror(H[L.horns]);
  if (L.ear && L.ear!=="none" && L.horns!=="nubs") out += mirror(H.nubs);
  out += `<circle cx="120" cy="92" r="46" fill="${c.m}"/>`;
  if (L.color==="galaxy") out += `<g fill="#fff" opacity=".85">${[[92,70,1.6],[146,66,1.4],[120,56,1.8],[84,92,1.3],[158,90,1.5],[110,68,1.1],[134,74,1.2]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g>`;
  if (L.horns==="unicorn") out += `<path d="M110 52 L120 6 L130 52Z" fill="#ffd86b" stroke="#e0a100" stroke-width="2"/><path d="M114 38 L127 33 M112 46 L129 41 M117 26 L124 23" stroke="#e0a100" stroke-width="2.5"/>`;
  out += `<circle cx="86" cy="108" r="8" fill="#ff8fa3" opacity=".55"/><circle cx="154" cy="108" r="8" fill="#ff8fa3" opacity=".55"/>`;
  if (L.magic==="freckles") out += `<g fill="#fff">${[[80,102,2.2],[88,112,1.8],[92,103,1.6],[84,116,1.4],[160,102,2.2],[152,112,1.8],[148,103,1.6],[156,116,1.4]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g><g fill="#ffd86b">${[[90,96,1.6],[150,96,1.6],[120,124,1.4]].map(([x,y,r])=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join("")}</g>`;
  // eyes
  const eyeRound = (x,r=11,p=6) => `<circle cx="${x}" cy="86" r="${r}" fill="#fff"/><circle cx="${x+1}" cy="88" r="${p}" fill="${INK}"/><circle cx="${x+3}" cy="85" r="${p/2.4}" fill="#fff"/>`;
  const star = (x,y,r) => { let s=""; for(let i=0;i<10;i++){ const a=i*Math.PI/5-Math.PI/2, rr=i%2?r*.45:r; s+=`${(x+Math.cos(a)*rr).toFixed(1)},${(y+Math.sin(a)*rr).toFixed(1)} `; } return `<polygon points="${s}" fill="#ffc23d" stroke="#d38f00" stroke-width="1.5"/>`; };
  if (L.eyes==="round") out += eyeRound(102)+eyeRound(138);
  if (L.eyes==="happy") out += `<path d="M92 88 Q102 78 112 88 M128 88 Q138 78 148 88" stroke="${INK}" stroke-width="4.5" fill="none" stroke-linecap="round"/>`;
  if (L.eyes==="big") out += `<circle cx="101" cy="86" r="15" fill="#fff"/><circle cx="139" cy="86" r="15" fill="#fff"/><circle cx="102" cy="88" r="10" fill="${INK}"/><circle cx="140" cy="88" r="10" fill="${INK}"/><circle cx="106" cy="84" r="4" fill="#fff"/><circle cx="144" cy="84" r="4" fill="#fff"/><circle cx="99" cy="92" r="2" fill="#fff"/><circle cx="137" cy="92" r="2" fill="#fff"/>`;
  if (L.eyes==="sparkly") out += `<circle cx="102" cy="86" r="13" fill="#fff"/><circle cx="138" cy="86" r="13" fill="#fff"/>`+star(102,87,11)+star(138,87,11);
  if (L.eyes==="glasses") out += eyeRound(102,10,5)+eyeRound(138,10,5)+`<circle cx="102" cy="87" r="15" fill="none" stroke="${INK}" stroke-width="4"/><circle cx="138" cy="87" r="15" fill="none" stroke="${INK}" stroke-width="4"/><path d="M117 86 L123 86" stroke="${INK}" stroke-width="4"/>`;
  if (L.eyes==="shades") out += `<path d="M84 78 L156 78 L154 90 Q150 100 138 100 Q126 100 124 88 L116 88 Q114 100 102 100 Q90 100 86 90Z" fill="${INK}"/><path d="M92 83 L100 83" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".7"/><path d="M130 83 L138 83" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".7"/>`;
  // snout + mouth
  out += `<ellipse cx="120" cy="110" rx="25" ry="15" fill="${c.b}"/><ellipse cx="112" cy="105" rx="2.6" ry="2" fill="${c.d}"/><ellipse cx="128" cy="105" rx="2.6" ry="2" fill="${c.d}"/>`;
  const smile = `<path d="M108 114 Q120 124 132 114" stroke="${INK}" stroke-width="3.5" fill="none" stroke-linecap="round"/>`;
  if (L.mouth==="smile") out += smile;
  if (L.mouth==="grin") out += `<path d="M105 112 Q120 132 135 112Z" fill="#7a2533"/><path d="M108 113 L132 113 L131 117 L109 117Z" fill="#fff"/>`;
  if (L.mouth==="tongue") out += smile+`<path d="M118 119 Q120 130 127 128 Q130 124 128 118Z" fill="#ff6f91"/>`;
  if (L.mouth==="wow") out += `<ellipse cx="120" cy="118" rx="6" ry="7" fill="#7a2533"/>`;
  if (L.mouth==="fang") out += smile+`<path d="M112 117 L115 124 L118 119Z M122 119 L125 124 L128 117Z" fill="#fff" stroke="${INK}" stroke-width="1"/>`;
  // hats
  const HAT = {
    crown:`<path d="M92 56 L94 28 L106 42 L120 22 L134 42 L146 28 L148 56Z" fill="#ffc23d" stroke="#d38f00" stroke-width="2.5"/><circle cx="120" cy="44" r="5" fill="#ff5a5f"/><circle cx="102" cy="48" r="3.5" fill="#3d8bff"/><circle cx="138" cy="48" r="3.5" fill="#22b06b"/>`,
    wizard:`<path d="M86 58 Q120 64 154 58 L128 -2 Z" fill="#5b4bd6"/><ellipse cx="120" cy="58" rx="40" ry="9" fill="#4436b0"/><g fill="#ffd86b"><circle cx="118" cy="30" r="3"/><circle cx="130" cy="44" r="2.5"/><circle cx="108" cy="46" r="2"/></g>`,
    bow:`<path d="M146 50 L128 38 L130 62Z M146 50 L166 38 L164 62Z" fill="#ff5fa2"/><circle cx="147" cy="50" r="7" fill="#e0408a"/>`,
    cap:`<path d="M80 66 Q82 30 120 30 Q158 30 160 66Z" fill="#3d8bff"/><path d="M80 64 Q60 66 50 74 Q70 74 92 68Z" fill="#2a63c0"/><circle cx="120" cy="32" r="5" fill="#2a63c0"/>`,
    headband:`<path d="M76 70 Q120 54 164 70 L164 82 Q120 66 76 82Z" fill="#e23d55"/><path d="M162 74 L190 62 L184 76 L194 88 L162 80Z" fill="#e23d55"/><circle cx="120" cy="68" r="5" fill="#fff"/>`,
    chef:`<rect x="94" y="40" width="52" height="20" rx="4" fill="#fff" stroke="#d7dce8" stroke-width="2"/><g fill="#fff" stroke="#d7dce8" stroke-width="2"><circle cx="102" cy="30" r="15"/><circle cx="138" cy="30" r="15"/><circle cx="120" cy="20" r="17"/></g><rect x="96" y="38" width="48" height="8" fill="#fff"/>`,
    flowers:`<g>${[[84,62,"#ff5fa2"],[96,50,"#ffc23d"],[110,44,"#9a6bff"],[124,43,"#ff5a5f"],[138,47,"#3d8bff"],[150,56,"#ff5fa2"],[158,66,"#ffc23d"]].map(([x,y,f])=>`<circle cx="${x}" cy="${y}" r="7" fill="${f}"/><circle cx="${x}" cy="${y}" r="2.6" fill="#fff6c9"/>`).join("")}</g>`,
    santahat:`<path d="M90 60 Q92 26 122 18 Q148 14 166 40 Q150 30 138 36 Q146 48 152 60 Q120 54 90 60Z" fill="#d6304a"/><circle cx="167" cy="42" r="7" fill="#fff" stroke="#e1e7f2" stroke-width="1.5"/><path d="M84 62 Q120 50 156 62 Q158 74 120 69 Q82 74 84 62Z" fill="#fff" stroke="#e1e7f2" stroke-width="2"/>`,
    elfhat:`<path d="M92 58 Q98 30 126 6 Q128 34 150 58Z" fill="#2f9e5b"/><path d="M104 50 L110 44 L116 50 L110 56Z M122 42 L128 36 L134 42 L128 48Z" fill="#ffd1d6" opacity=".9"/><path d="M88 56 Q120 48 152 56 L152 65 Q120 59 88 65Z" fill="#d6304a"/><circle cx="126" cy="6" r="5" fill="#ffc23d" stroke="#d38f00" stroke-width="1.5"/>`,
    tiara:`<path d="M96 54 Q120 40 144 54 L138 46 L130 48 L120 30 L110 48 L102 46Z" fill="#dfe6f5" stroke="#9aa6c4" stroke-width="2"/><circle cx="120" cy="40" r="4" fill="#ff8fc7"/>`,
  };
  if (HAT[L.hat]) out += HAT[L.hat];
  if (L.ear==="sapphire") out += mirror(`<g transform="translate(52.3,-9.4) scale(.55)"><path d="M74 99 L80.5 107 L74 115 L67.5 107Z" fill="#2457d6" stroke="#12327f" stroke-width="1.5" stroke-linejoin="round"/><path d="M74 99 L80.5 107 L74 107Z" fill="#6fa0ff"/><path d="M67.5 107 L80.5 107" stroke="#bcd6ff" stroke-width=".8"/><path d="M74 99 L74 115" stroke="#12327f" stroke-width=".6" opacity=".5"/><path d="M72 103 L70.5 106" stroke="#fff" stroke-width="1.2" stroke-linecap="round" opacity=".8"/><path d="M74 119 L77 123 L74 127 L71 123Z" fill="#2457d6" stroke="#12327f" stroke-width="1" stroke-linejoin="round"/><path d="M74 119 L77 123 L74 123Z" fill="#6fa0ff"/></g>`);
  if (L.ear==="goldhoop") out += mirror(`<circle cx="91" cy="52" r="4.6" fill="none" stroke="#ffc23d" stroke-width="2.4"/><circle cx="91" cy="52" r="4.6" fill="none" stroke="#d38f00" stroke-width=".7" opacity=".6"/><circle cx="92.5" cy="60" r="4" fill="none" stroke="#ffc23d" stroke-width="2.2"/>`);
  if (L.ear==="holly") out += mirror(`<circle cx="91" cy="52" r="3.2" fill="#d6304a" stroke="#8f1a2c" stroke-width="1"/><path d="M91 56 Q84 56 85 63 Q91 62 91 56Z M91 56 Q98 56 97 63 Q91 62 91 56Z" fill="#2f9e5b" stroke="#1d6b3e" stroke-width="1"/><circle cx="91" cy="59" r="2.4" fill="#d6304a"/>`);
  if (L.ear==="bauble") out += mirror(`<path d="M91 49 V53" stroke="#d38f00" stroke-width="1.6"/><circle cx="91" cy="59" r="6" fill="#d6304a" stroke="#8f1a2c" stroke-width="1.2"/><path d="M85.5 58 Q91 61 96.5 58" stroke="#ffc23d" stroke-width="1.6" fill="none"/><circle cx="88.6" cy="56.4" r="1.4" fill="#fff" opacity=".8"/>`);
  if (L.ear==="yellowbar") out += mirror(`<g transform="translate(37.2,-18.2) scale(.7)"><circle cx="74" cy="106" r="6.5" fill="none" stroke="#ffc23d" stroke-width="3.5"/><circle cx="74" cy="106" r="6.5" fill="none" stroke="#d38f00" stroke-width="1" opacity=".6"/><rect x="72.3" y="112" width="3.4" height="17" rx="1.7" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/><circle cx="74" cy="130" r="2.6" fill="#ffc23d" stroke="#d38f00" stroke-width="1"/></g>`);
  return `<svg viewBox="0 0 240 240" width="${px}" height="${px}" role="img" aria-label="Dragon"><defs>${defs}</defs>${out}</svg>`;
}

const shopLocked = k => k.lockShop!==false && isSchoolDay() && tasksLeft(k) > 0;
function viewDragon(){
  const k = S.kid; setKidTheme(k.id); ensureDragon(k);
  const cat = S.shopCat || "color", sec = SHOP.find(s=>s.cat===cat);
  const tryLook = Object.assign({}, k.look, S.tryOn||{});
  const sel = S.tryOn ? Object.entries(S.tryOn)[0] : null;
  let action = "";
  if (sel){
    const [c, v] = sel, item = SHOP.find(s=>s.cat===c).items.find(i=>i[0]===v), owned = k.owned.includes(c+":"+v), left = starsLeft(k);
    if (owned) action = `<button class="btn big" data-act="wear">Wear ${esc(item[1])}</button>`;
    else if (shopLocked(k)) action = `<div class="lockbox">The shop opens when today's quest is done. ${tasksLeft(k)} task${tasksLeft(k)>1?"s":""} left.</div>`;
    else if (left >= item[2]) action = `<button class="btn gold big" data-act="buy">Buy for ${item[2]} ${STAR}</button>`;
    else action = `<div class="note warn"><strong>${item[2]-left} more stars needed</strong>Finish quests to earn more stars.</div>`;
    action += `<button class="link" data-act="tryclear">Put it back</button>`;
  }
  const tiles = sec.items.filter(it => !(it[3]==="xmas" && !XMAS_ON(k) && !k.owned.includes(cat+":"+it[0]) && k.look[cat]!==it[0])).map(([v,name,price,tag]) => {
    const key = cat+":"+v, owned = k.owned.includes(key), wearing = k.look[cat]===v, trying = S.tryOn && S.tryOn[cat]===v;
    return `<button class="shoptile ${wearing?"wearing":""} ${trying?"trying":""}" data-act="tryon" data-c="${cat}" data-v="${v}">
      ${tag==="xmas" ? `<span class="xtag">Christmas</span>` : ""}
      ${dragonSVG(Object.assign({}, k.look, {[cat]:v}), 92)}
      <span class="tn">${esc(name)}</span>
      <span class="tp">${wearing ? "Wearing" : owned ? "Yours" : `${STAR} ${price}`}</span></button>`;
  }).join("");
  return `${topbar(`<button class="iconbtn xbtn" data-act="kidhome" aria-label="Close and go to my skill map">${XICON}</button>`)}
  <div class="stack">
    <div class="dragonstage">
      <div class="bigdragon">${dragonSVG(tryLook, 240)}</div>
      <div class="stack" style="gap:12px; min-width:0">
        <div class="field"><label for="petname">My dragon's name</label><input type="text" id="petname" maxlength="24" placeholder="Name your dragon" value="${esc(k.petName)}"></div>
        <div class="pillrow"><span class="pill big">${STAR} ${starsLeft(k)} stars to spend</span></div>
        ${shopLocked(k) && !S.tryOn ? `<div class="lockbox">Shop is locked until today's quest is done (${tasksLeft(k)} left). You can still try things on and wear what you own.</div>` : ""}
        <div class="row">${action}</div>
      </div>
    </div>
    <div class="shoptabs">${SHOP.map(s=>`<button class="${s.cat===cat?"on":""}" data-act="shopcat" data-c="${s.cat}">${s.label}</button>`).join("")}</div>
    <div class="shopgrid">${tiles}</div>
  </div>`;
}

// ====== Homeschool portfolio add-on (records, evaluations and portfolio reviews; Florida codes when the family picks Florida) ======
BEST["F.1.4"] = {name:"Reading fluency", 3:"Read grade-level texts with accuracy, automaticity, and appropriate prosody or expression.", 4:"Read grade-level texts with accuracy, automaticity, and appropriate prosody or expression.", 5:"Read grade-level texts with accuracy, automaticity, and appropriate prosody or expression."};
BEST["C.2.1"] = {name:"Oral presentation", 3:"Present information orally, in a logical sequence, using nonverbal cues, appropriate volume, and clear pronunciation.", 4:"Present information orally, in a logical sequence, using nonverbal cues, appropriate volume, and clear pronunciation.", 5:"Present information orally, in a logical sequence, using nonverbal cues, appropriate volume, clear pronunciation, and appropriate pacing.", 6:"Present information orally, in a logical sequence, using body language, appropriate volume, clear pronunciation, and appropriate pacing."};
BEST["C.5.1"] = {name:"Multimedia", 3:"Use two or more multimedia elements to enhance oral or written tasks.", 4:"Arrange multimedia elements to create emphasis in oral or written tasks.", 5:"Arrange multimedia elements to create emphasis in oral or written tasks.", 6:"Integrate diverse digital media to enhance audience engagement in oral or written tasks."};
BEST["C.5.2"] = {name:"Digital writing tools", 3:"Use digital writing tools individually or collaboratively to plan, draft, and revise writing.", 4:"Use digital writing tools individually or collaboratively to plan, draft, and revise writing.", 5:"Use digital writing tools individually or collaboratively to plan, draft, and revise writing.", 6:"Use digital tools to produce writing."};
const PF_STDS = ["F.1.3","F.1.4","R.1.1","R.1.2","R.1.3","R.1.4","R.2.1","R.2.2","R.2.3","R.2.4","R.3.1","R.3.2","R.3.3","C.1.2","C.1.3","C.1.4","C.1.5","C.2.1","C.3.1","C.4.1","C.5.1","C.5.2","V.1.1","V.1.2","V.1.3"];
const STATUS_RANK = {none:0, introduced:1, practicing:2, mastered:3};
const STATUS_WORD = {none:"Not started", introduced:"Introduced", practicing:"Practicing", mastered:"Mastered"};
const SEASONS = [{id:"fall", name:"Fall"}, {id:"winter", name:"Winter"}, {id:"spring", name:"Spring"}];
const SAMPLE_GROUPS = [
  {id:"reading", name:"Reading and vocabulary", test: f => /^R\.|^V\./.test(f||"")},
  {id:"writing", name:"Writing", test: f => /^C\.1\.[2-5]|^C\.4|^C\.5/.test(f||"")},
  {id:"conventions", name:"Spelling and conventions", test: f => /^C\.3|^F\./.test(f||"")},
];
const sampleGroup = (fam, skill) => (SAMPLE_GROUPS.find(g => g.test(fam))?.id || "writing");
const isFL = k => k.stdSet === "fl";

function ensurePortfolio(k){
  k.portfolio = Object.assign({on: false, schoolYear: "2026 to 2027", evalDate: "", narrative: "", backfilled: false, override: {}, startedAt: Date.now()}, k.portfolio || {});
  if (!k.stdProg) k.stdProg = {};
}
const famFor = sid => SKILL_STD[sid] || "";
function codeFor(k, fam){ if (!fam || !BEST[fam] || !isFL(k)) return ""; const g = k.grade||3; const gg = BEST[fam][g] ? g : [3,4,5,6].find(x=>BEST[fam][x]); return `ELA.${gg}.${fam}`; }
const pfCol = (k, name) => S.db ? S.db.doc("kids/"+k.id).collection(name) : null;
const newId = () => Date.now() + "-" + Math.random().toString(36).slice(2,7);
async function pfAdd(k, name, data, id){ const col = pfCol(k, name); if (!col) return null; const did = id || newId(); try{ await col.doc(did).set(data); return did; }catch(e){ console.warn("portfolio write failed", e); return null; } }
async function pfAll(k, name){ const col = pfCol(k, name); if (!col) return []; try{ const snap = await col.limit(1000).get(); return snap.docs.map(d => Object.assign({_id:d.id}, d.data())); }catch(e){ return []; } }

// standards progress: introduced, practicing, mastered (never moves backward on its own)
function updateStdProg(k, fam){
  if (!fam || !BEST[fam]) return;
  const sk = Object.entries(k.skills).filter(([sid]) => SKILL_STD[sid]===fam);
  const n = sk.reduce((a,[,s])=>a+(s.n||0),0); if (!n) return;
  const acc = sk.reduce((a,[,s])=>a+(s.acc||0)*(s.n||0),0)/n;
  const minLvl = Math.min(...sk.filter(([,s])=>s.n).map(([,s])=>s.level));
  let st = "introduced";
  if (n >= 3) st = "practicing";
  if (n >= 5 && acc >= 0.8 && minLvl >= (k.grade||3)) st = "mastered";
  const cur = k.stdProg[fam] || {status:"none", history:[]};
  if (STATUS_RANK[st] > STATUS_RANK[cur.status]){
    cur.status = st; cur.date = dayKey(); cur.history = [...(cur.history||[]), {status:st, date:dayKey()}];
    k.stdProg[fam] = cur;
  }
}
const stdStatus = (k, fam) => { const o = k.portfolio?.override?.[fam]; return o && o.status ? o : (k.stdProg?.[fam] || {status:"none"}); };

// compress a photo before storing it
function shrinkImage(file, max=1600){
  return new Promise((res) => {
    const img = new Image(), url = URL.createObjectURL(file);
    img.onload = () => { const r = Math.min(1, max/Math.max(img.width, img.height)); const c = document.createElement("canvas");
      c.width = Math.round(img.width*r); c.height = Math.round(img.height*r); c.getContext("2d").drawImage(img,0,0,c.width,c.height);
      c.toBlob(b => { URL.revokeObjectURL(url); res(b || file); }, "image/jpeg", 0.82); };
    img.onerror = () => { URL.revokeObjectURL(url); res(file); };
    img.src = url;
  });
}
async function storePhoto(file){
  if (!S.assets || !file) return null;
  try{ const blob = await shrinkImage(file); const r = await S.assets.upload(blob, {type:"image/jpeg"}); return r.id; }catch(e){ console.warn("photo upload failed", e); return null; }
}

// called after every finished task
async function portfolioRecord(k, it, score, response, minutes, checkpoint, snap){
  ensurePortfolio(k);
  const fam = it._fam || famFor(it.skill);
  if (!checkpoint) updateStdProg(k, fam);
  if (!k.portfolio.on || !S.db) return;
  const code = codeFor(k, fam);
  pfAdd(k, "log", {date:dayKey(), ts:Date.now(), minutes, kind: checkpoint ? "checkpoint" : "task", skill:it.skill, skillName:SKILLS[it.skill]?.name||"", fam, code, title:it.title||"", score:Math.round(score*100)/100});
  if (it.type === "mc") return;
  if (it.type === "proj" && !snap.published) return;
  const photoId = snap.photo ? await storePhoto(snap.photo) : null;
  const fb = snap.feedback;
  pfAdd(k, "samples", {date:dayKey(), ts:Date.now(), skill:it.skill, skillName:SKILLS[it.skill]?.name||"", fam, code, group: sampleGroup(fam, it.skill),
    title:it.title||"", type:it.type, prompt: String(it.prompt||it.instructions||it.question||"").slice(0,800), passage: it.text ? String(it.text).slice(0,600) : "",
    original: it.sentence || "", text: String(snap.typed && typeof snap.typed === "string" ? snap.typed : (response||"")).slice(0,3000),
    transcript: fb?.transcript || "", photoId: photoId || "", score: Math.round(score*100)/100,
    feedback: fb ? [fb.glow, fb.grow].filter(Boolean).join(" ") : (snap.note||""), checkpoint: checkpoint ? checkpoint.label : "", starred:false});
}

// ---------- checkpoints ----------
function checkpointPrompt(k){
  const g = k.grade || 3;
  const spellMix = g >= 5 ? "multisyllable words with suffixes like tion, sion, ous, able and ible, words built from Greek and Latin parts, and unstressed vowel sounds" : g === 4 ? "less common vowel teams, dge and tch, multisyllable words and adding endings" : "vowel teams, r controlled vowels, dge and tch, and adding endings";
  const writeLook = g >= 5 ? '["States a clear claim","Gives at least two reasons","Supports each reason with a specific example or evidence","Uses varied transitions","Ends with a conclusion that ties back to the claim"]' : '["Says your opinion clearly","Gives two reasons","Adds a detail for each reason","Uses a linking word like because or also","Ends with a closing sentence"]';
  return `Build a FIXED FORMAT English language arts checkpoint for ${k.name}, grade ${g}. This checkpoint is given in fall, winter and spring in the same format so growth can be compared, so every item must be at grade ${g} difficulty exactly (not above, not below). All content ORIGINAL. Theme passages and prompts around: ${k.interests||"kid friendly topics"}. No em dashes. Talk to them as "you".
Return a JSON array of EXACTLY 14 items in this order. Every item also has "part" set as shown, and mc items have "hint":"".
1 to 3: ONE original story passage of 180 to 300 words, repeated in the "passage" of all three; mc; part "Reading: stories". Item 1 skill "std.theme" (a theme of the story). Item 2 skill "read.character" (how a character changes or why). Item 3 skill "read.figurative" (meaning of a metaphor, personification or hyperbole in the passage).
4 to 6: ONE original informational passage of 180 to 300 words with text features written with the PASSAGE FORMAT markers (# title, ## headings, **bold** words, [picture] plus [caption], [sidebar]), repeated in all three; mc; part "Reading: nonfiction". Item 4 skill "std.centralidea". Item 5 skill "std.features" (what a feature or the text structure shows). Item 6 skill "std.purpose" (author's purpose).
7 to 9: mc; part "Vocabulary". Item 7 skill "read.vocab" (context clues in a sentence). Item 8 skill "spell.morph" (meaning of a prefix or suffix). Item 9 skill "std.academic" (a school word like compare, describe, evidence).
10: dictation; skill "spell.patterns"; part "Spelling"; exactly 8 grade ${g} words that cover several patterns (${spellMix}), with graphemes; pattern "Mixed grade ${g} patterns"; teach "".
11 to 13: fix; part "Conventions". Item 11 skill "gram.caps" (capitals and end marks, 3 errors). Item 12 skill "gram.commas" (commas in a series or a date, 2 errors). Item 13 skill "gram.dialogue" (quotation marks and the comma, 3 errors).
14: open; skill "write.opinion"; part "Writing"; a kid friendly opinion question; lookFor exactly ${writeLook}; example a strong grade ${g} answer.
JSON SHAPES:
${TYPE_SHAPES}
PASSAGE FORMAT markers, each on its own line: "# Title", "## Heading", "[picture] what it shows" then "[caption] text" on the next line, "[sidebar: Tip!] text". Wrap key words in **double asterisks**. Do not add Part B evidence objects in the checkpoint.
Every mc has exactly one clearly correct answer; check it twice. Reply with only the JSON array.`;
}
const CP_PARTS = ["Reading: stories","Reading: stories","Reading: stories","Reading: nonfiction","Reading: nonfiction","Reading: nonfiction","Vocabulary","Vocabulary","Vocabulary","Spelling","Conventions","Conventions","Conventions","Writing","Handwriting"];
async function buildCheckpoint(k, season){
  const out = await S.sample.json(checkpointPrompt(k), {cache:false});
  let items = (Array.isArray(out) ? out : []).map((it,i) => { if (it && !it.part) it.part = CP_PARTS[i]; return it; }).filter(validItem);
  items = items.map(it => it.type==="mc" ? shuffleMC(it) : it);
  items.forEach(it => { delete it.lesson; if (it.type==="mc") it.hint = ""; });
  if (items.length < 10) throw {code:"invalid_json"};
  const yr = (k.portfolio?.schoolYear||"").replace(/\D+/g,"-").replace(/^-|-$/g,"") || String(new Date().getFullYear());
  return {items, made: Date.now(), checkpoint:{season, label: SEASONS.find(s=>s.id===season).name + " checkpoint", id: `${yr}-${season}`}};
}
async function saveCheckpointResult(k, c){
  const parts = {};
  c.items.forEach((it,i) => { const r = c.results[i]; if (!r) return; const p = it.part || "Other"; if (p==="Handwriting") return; (parts[p] = parts[p] || []).push(r.score); });
  const summary = {}; for (const [p,arr] of Object.entries(parts)) summary[p] = Math.round(arr.reduce((a,b)=>a+b,0)/arr.length*100);
  const wp = c.items.map((it,i) => it.part==="Writing" ? c.results[i]?.points : null).find(Boolean) || null;
  const missed = [...new Set(c.items.map((it,i) => (c.results[i] && c.results[i].score < 0.6) ? it.skill : null).filter(Boolean))];
  const doc = {season:c.checkpoint.season, label:c.checkpoint.label, date:dayKey(), grade:k.grade, parts:summary, writingPoints: wp, missed,
    total: Math.round(Object.values(summary).reduce((a,b)=>a+b,0)/Math.max(1,Object.keys(summary).length))};
  k.portfolio.checkpoints = Object.assign({}, k.portfolio.checkpoints||{}, {[c.checkpoint.season]: doc});
  await pfAdd(k, "checkpoints", doc, c.checkpoint.id);
  return doc;
}

// ---------- portfolio data load + view ----------
async function loadPortfolio(k){
  S.pf = {kid:k.id, loading:true, log:[], samples:[]}; render();
  ensurePortfolio(k);
  if (S.db && !k.portfolio.backfilled){
    // bring in tasks finished before the log existed (minutes were not tracked then)
    const start = k.portfolio.startedAt || Date.now();
    for (const r of (k.recent||[]).slice().reverse().filter(r => (r.id||0) < start)){
      const fam = famFor(r.skill);
      await pfAdd(k, "log", {date:r.day, ts:r.id||Date.now(), minutes:null, kind:"task", skill:r.skill, skillName:SKILLS[r.skill]?.name||"", fam, code:codeFor(k,fam), title:r.title||"", score:r.score||0, backfill:true});
      if (r.type && r.type!=="mc" && r.response) await pfAdd(k, "samples", {date:r.day, ts:r.id||Date.now(), skill:r.skill, skillName:SKILLS[r.skill]?.name||"", fam, code:codeFor(k,fam), group:sampleGroup(fam, r.skill),
        title:r.title||"", type:r.type, prompt:String(r.item?.prompt||r.item?.instructions||r.item?.question||"").slice(0,800), passage:"", original:r.item?.sentence||"",
        text:String(r.response||"").slice(0,3000), transcript:"", photoId:"", score:r.score||0, feedback:String(r.feedback||"").slice(0,600), checkpoint:"", starred:false});
    }
    for (const sid of Object.keys(k.skills)) updateStdProg(k, famFor(sid));
    k.portfolio.backfilled = true; await saveKid(k);
  }
  const [log, samples] = await Promise.all([pfAll(k,"log"), pfAll(k,"samples")]);
  log.sort((a,b)=>(b.ts||0)-(a.ts||0)); samples.sort((a,b)=>(b.ts||0)-(a.ts||0));
  S.pf = {kid:k.id, loading:false, log, samples};
  if (S.view==="parent") render();
}
function monthKey(d){ return (d||"").slice(0,7); }
function monthName(mk){ if (!mk) return ""; const [y,m] = mk.split("-"); return new Date(+y, +m-1, 1).toLocaleDateString(undefined,{month:"long", year:"numeric"}); }
function monthSummary(log){
  const m = {};
  for (const e of log){ const mk = monthKey(e.date); if (!mk) continue; const o = m[mk] = m[mk] || {app:0, off:0, tasks:0, untimed:0, skills:{}, offline:[]};
    if (e.kind==="offline"){ o.off += e.minutes||0; o.offline.push(e.title); }
    else { o.tasks++; if (e.minutes==null) o.untimed++; else o.app += e.minutes; if (e.skillName) o.skills[e.skillName] = (o.skills[e.skillName]||0)+1; } }
  return Object.entries(m).sort((a,b)=>a[0]<b[0]?-1:1);
}
const fmtMin = n => n >= 60 ? `${Math.floor(n/60)} hr ${Math.round(n%60)} min` : `${Math.round(n)} min`;
function pickSamples(samples, group, n=3){
  const pool = samples.filter(s => s.group===group);
  const starred = pool.filter(s=>s.starred);
  const rest = pool.filter(s=>!s.starred).sort((a,b)=>(b.score||0)-(a.score||0));
  const out = [...starred]; const months = new Set(out.map(s=>monthKey(s.date)));
  for (const s of rest){ if (out.length>=n) break; if (!months.has(monthKey(s.date)) || rest.length < n*2){ out.push(s); months.add(monthKey(s.date)); } }
  for (const s of rest){ if (out.length>=n) break; if (!out.includes(s)) out.push(s); }
  return out.slice(0,n).sort((a,b)=>(a.ts||0)-(b.ts||0));
}
function evalTimeline(k){
  const d = k.portfolio.evalDate; if (!d) return `<p class="small muted">Add an evaluation or review date if you have one, and a timeline will show here.</p>`;
  const due = new Date(d+"T12:00"), spring = new Date(due - 42*864e5), book = new Date(due - 30*864e5);
  const f = x => x.toLocaleDateString(undefined,{month:"short", day:"numeric", year:"numeric"});
  return `<div class="tl"><div><b>Fall checkpoint</b><span>Now</span></div><div><b>Winter checkpoint</b><span>January</span></div><div><b>Spring checkpoint, then the packet</b><span>Around ${f(spring)}</span></div><div><b>Book your evaluator, if you use one</b><span>By ${f(book)}</span></div><div><b>Evaluation due</b><span>${f(due)}</span></div></div>`;
}
function cpCard(k){
  ensurePortfolio(k);
  const P = k.portfolio, g = k.grade||3;
  const cps = P.checkpoints || {};
  const parts = [...new Set(Object.values(cps).flatMap(c=>Object.keys(c.parts||{})))];
  const cpRows = parts.map(p => `<tr><td><b>${esc(p)}</b></td>${SEASONS.map(s=>`<td class="n">${cps[s.id]?.parts?.[p]!=null?cps[s.id].parts[p]+"%":"–"}</td>`).join("")}</tr>`).join("");
  const wpoints = [...new Set(SEASONS.flatMap(s => (cps[s.id]?.writingPoints||[]).map(x => x.point)))];
  const wpRows = wpoints.map(pt => `<tr><td>${esc(pt)}</td>${SEASONS.map(s => { const x = (cps[s.id]?.writingPoints||[]).find(y => y.point===pt); return `<td class="n">${x ? `<span class="wpdots" aria-label="${x.score} of 4">${"●".repeat(x.score)}<i>${"●".repeat(4-x.score)}</i></span> ${x.score} of 4` : "–"}</td>`; }).join("")}</tr>`).join("");
  const queued = k.next?.checkpoint;
  const cpButtons = SEASONS.map(s => cps[s.id] ? `<div class="cpcell done"><b>${s.name}</b><span>Taken ${esc(fmtDay(cps[s.id].date))}</span><span>${cps[s.id].total}% overall</span></div>`
    : `<div class="cpcell"><b>${s.name}</b>${queued && queued.season===s.id ? `<span>Ready for ${esc(k.name)}. It's their next quest.</span>` : `<button class="btn soft" data-act="pfcp" data-s="${s.id}" ${S.pfBusy?"disabled":""}>${S.pfBusy===s.id?"Building...":"Set up "+s.name.toLowerCase()+" checkpoint"}</button>`}</div>`).join("");
  return `<div class="card stack"><h3>Checkpoints</h3>
    <p class="small muted">The same format each time, at grade ${g} level, with no hints or lessons, so growth is easy to compare. It doesn't change their practice levels.</p>
    <div class="cpgrid">${cpButtons}</div>
    ${S.pfErr?`<p class="small" style="color:var(--bad)">${esc(S.pfErr)}</p>`:""}
    ${parts.length ? `<div class="tablewrap"><table><thead><tr><th>Part</th>${SEASONS.map(s=>`<th>${s.name}</th>`).join("")}</tr></thead><tbody>${cpRows}</tbody></table></div>` : ""}
    ${wpRows ? `<h4 style="margin:6px 0 0">Writing, point by point</h4><p class="small muted">Each point of a strong answer is scored 0 to 4, so you can see exactly which writing moves are growing.</p><div class="tablewrap"><table><thead><tr><th>Writing point</th>${SEASONS.map(s=>`<th>${s.name}</th>`).join("")}</tr></thead><tbody>${wpRows}</tbody></table></div>` : ""}
  </div>`;
}
function viewPortfolio(k){
  ensurePortfolio(k);
  if (!window.MMWL?.portfolio) return `<div class="card stack"><h3>Homeschool portfolio add-on</h3><p>Keep a dated activity log, typed work samples, a skills progress chart and checkpoint results for ${esc(k.name)}, plus a parent narrative drafted from their work. When it's time, download it all as one PDF packet for your records, an annual evaluation or a portfolio review.</p>${window.MMWL?.portfolioUrl ? `<div><a class="btn" href="${esc(window.MMWL.portfolioUrl)}">Get the portfolio</a></div>` : `<p class="muted small">Coming soon.</p>`}</div>`;
  const P = k.portfolio;
  if (!P.on) return `<div class="card stack"><h3>Homeschool portfolio</h3><p>The portfolio is off for ${esc(k.name)}. Turn it on to start keeping a dated activity log, typed work samples and fall, winter and spring checkpoints, plus a PDF packet for your records, an annual evaluation or a portfolio review.</p><div><button class="btn" data-act="pfon">Turn on the portfolio</button></div></div>`;
  if (!S.pf || S.pf.kid!==k.id){ setTimeout(()=>loadPortfolio(k), 0); return `<div class="card center"><div class="spinner"></div><p class="muted">Loading ${esc(k.name)}'s portfolio</p></div>`; }
  if (S.pf.loading) return `<div class="card center"><div class="spinner"></div><p class="muted">Loading ${esc(k.name)}'s portfolio</p></div>`;
  const {log, samples} = S.pf, g = k.grade||3;
  const stdRows = PF_STDS.filter(f=>BEST[f]).map(f => { const st = stdStatus(k,f), ov = P.override?.[f]?.status || "";
    const gg = BEST[f][g] ? g : [3,4,5,6].find(x=>BEST[f][x]);
    return `<tr>${isFL(k)?`<td class="n"><b>ELA.${gg}.${f}</b></td>`:""}<td><b>${esc(BEST[f].name)}</b><br><span class="muted small">${esc(BEST[f][gg])}</span></td>
      <td><span class="stat ${st.status==="mastered"?"easy":st.status==="practicing"?"right":st.status==="introduced"?"tricky":"none"}">${STATUS_WORD[st.status||"none"]}</span>${st.date?`<br><span class="muted small">since ${esc(st.date)}</span>`:""}</td>
      <td><select class="pfov" data-f="${f}" aria-label="Set status for ${esc(BEST[f].name)}"><option value="">Automatic</option>${["introduced","practicing","mastered"].map(x=>`<option value="${x}" ${ov===x?"selected":""}>${STATUS_WORD[x]}</option>`).join("")}</select></td></tr>`; }).join("");
  const months = monthSummary(log);
  const totalMin = log.reduce((a,e)=>a+(e.minutes||0),0);
  const monthRows = months.map(([mk,o]) => `<tr><td><b>${esc(monthName(mk))}</b></td><td class="n">${o.tasks}${o.untimed?`<br><span class="muted small">${o.untimed} untimed</span>`:""}</td><td class="n">${fmtMin(o.app)}</td><td class="n">${fmtMin(o.off)}</td><td class="small">${Object.entries(o.skills).sort((a,b)=>b[1]-a[1]).slice(0,4).map(([n])=>esc(n)).join(", ")}${o.offline.length?`<br><span class="muted">Offline: ${o.offline.slice(0,3).map(esc).join(", ")}</span>`:""}</td></tr>`).join("");
  const logRows = log.slice(0,25).map(e => `<tr><td class="n">${esc(e.date||"")}</td><td>${esc(e.kind==="offline"?e.title:(e.skillName||""))}${e.kind==="checkpoint"?` <span class="stat right">checkpoint</span>`:""}${e.kind==="offline"?` <span class="stat none">offline</span>`:`<br><span class="muted small">${esc(e.title||"")}</span>`}</td><td class="n">${esc(e.code||"")}</td><td class="n">${e.minutes==null?"–":e.minutes+" min"}</td></tr>`).join("");
  const stdOptions = PF_STDS.filter(f=>BEST[f]).map(f=>`<option value="${f}">${esc(codeFor(k,f))} ${esc(BEST[f].name)}</option>`).join("");
  const sampleCards = SAMPLE_GROUPS.map(grp => { const list = samples.filter(s=>s.group===grp.id).slice(0,12);
    return `<div class="sgroup"><h4>${esc(grp.name)} <span class="muted small">${samples.filter(s=>s.group===grp.id).length} saved</span></h4>${list.length ? `<div class="sgrid">${list.map(s=>`<div class="scard ${s.starred?"starred":""}">
      ${s.photoId?`<img src="/_blob/${esc(s.photoId)}" alt="Photo of their work" loading="lazy">`:""}
      <div class="small"><b>${esc(s.title||s.skillName||"Work sample")}</b><br><span class="muted">${esc(s.date)} · ${esc(s.code||s.skillName||"")}${s.checkpoint?" · "+esc(s.checkpoint):""}</span></div>
      ${s.text&&!s.photoId?`<div class="stext">${esc(String(s.text).slice(0,220))}${String(s.text).length>220?"…":""}</div>`:""}
      <button class="starbtn ${s.starred?"on":""}" data-act="pfstar" data-id="${esc(s._id)}" aria-label="${s.starred?"Remove from packet":"Use in packet"}">${STAR}<span>${s.starred?"In packet":"Use in packet"}</span></button></div>`).join("")}</div>` : `<p class="muted small">Nothing yet.</p>`}</div>`; }).join("");
  return `<div class="card stack">
    <div class="spread"><h3>${esc(k.name)}'s homeschool portfolio</h3><span class="muted small">${log.length} log entries · ${fmtMin(totalMin)} timed</span></div>
    <p class="small muted">Everything they do in Daily Quest is logged with the date, minutes and skill${isFL(k)?" and Florida B.E.S.T. code":""}. Their writing, sentence fixes and spelling are saved as work samples. Tasks from before the portfolio was turned on are included without minutes.</p>
    <div class="grid2">
      <div class="field"><label for="pf-name">Name to print on the packet (only used in the PDF, never saved)</label><input type="text" id="pf-name" value="${esc(S.pfName||"")}" placeholder="${esc(k.name)}"></div>
      <div class="field"><label for="pf-year">School year</label><input type="text" id="pf-year" value="${esc(P.schoolYear||"")}"></div>
      <div class="field"><label for="pf-date">Evaluation or review date (optional)</label><input type="date" id="pf-date" value="${esc(P.evalDate||"")}"></div>
    </div>
    <div class="row"><button class="btn ghost" data-act="pfsave">Save</button><span class="muted small" id="pfsaved"></span></div>
    ${evalTimeline(k)}
  </div>
  ${cpCard(k)}
  <div class="card stack"><h3>Grade ${g} ${isFL(k)?"standards":"skills"} progress</h3>
    <p class="small muted">Introduced after their first task on a standard, practicing after three, mastered after five or more with about 80% right at grade level. Standards they work on away from the app (like reading aloud or presenting) can be set by hand.</p>
    <div class="tablewrap"><table><thead><tr>${isFL(k)?"<th>Benchmark</th>":""}<th>What it asks</th><th>Status</th><th>Set by hand</th></tr></thead><tbody>${stdRows}</tbody></table></div>
  </div>
  <div class="card stack"><h3>Activity log</h3>
    ${months.length ? `<div class="tablewrap"><table><thead><tr><th>Month</th><th>Tasks</th><th>Daily Quest time</th><th>Offline time</th><th>Main skills</th></tr></thead><tbody>${monthRows}</tbody></table></div>` : `<p class="muted">Their finished tasks will show up here.</p>`}
    <details><summary class="link" style="display:inline">Add something they did away from the app</summary>
      <div class="stack" style="margin-top:10px"><div class="grid2">
        <div class="field"><label for="off-date">Date</label><input type="date" id="off-date" value="${dayKey()}"></div>
        <div class="field"><label for="off-min">Minutes</label><input type="text" id="off-min" inputmode="numeric" placeholder="30"></div>
        <div class="field"><label for="off-std">${isFL(k)?"Standard":"Skill area"}</label><select id="off-std"><option value="">None</option>${stdOptions}</select></div></div>
        <div class="field"><label for="off-what">What they did</label><input type="text" id="off-what" placeholder="Read two chapters aloud"></div>
        <div class="row"><button class="btn soft" data-act="pfoff">Add to the log</button><span class="muted small" id="offsaved"></span></div></div></details>
    ${logRows ? `<details><summary class="link" style="display:inline">See the latest entries</summary><div class="tablewrap" style="margin-top:8px"><table><thead><tr><th>Date</th><th>Activity</th><th>Code</th><th>Time</th></tr></thead><tbody>${logRows}</tbody></table></div></details>` : ""}
  </div>
  <div class="card stack"><h3>Work samples</h3>
    <p class="small muted">Tap "Use in packet" on their best pieces. If you don't pick, the packet uses their strongest piece from different months, up to 3 per group.</p>

    ${sampleCards}
  </div>
  <div class="card stack"><h3>Portfolio packet</h3>
    <p class="small muted">One PDF with a cover page, hours and activities by month, the ${isFL(k)?"standards":"skills"} progress chart, checkpoint results side by side, 2 or 3 dated work samples per group, and your parent narrative.</p>
    <div class="field"><label for="pf-narr">Parent narrative</label><textarea id="pf-narr" style="min-height:160px" placeholder="A short summary of their strengths and growth this year">${esc(P.narrative||"")}</textarea></div>
    <div class="row"><button class="btn ghost" data-act="pfnarr" ${S.pfNarr?"disabled":""}>${S.pfNarr?"Drafting...":"Draft it from their data"}</button><button class="btn" data-act="pfpdf" ${S.pfPdf?"disabled":""}>${S.pfPdf?"Building the PDF...":"Download the packet"}</button></div>
    ${S.pfMsg?`<p class="small">${esc(S.pfMsg)}</p>`:""}
  </div>`;
}

async function draftNarrative(k){
  const {log, samples} = S.pf;
  const months = monthSummary(log).map(([mk,o])=>`${monthName(mk)}: ${o.tasks} tasks, ${fmtMin(o.app+o.off)}`).join("; ");
  const stds = PF_STDS.filter(f=>BEST[f]).map(f=>`${BEST[f].name}: ${STATUS_WORD[stdStatus(k,f).status||"none"]}`).join("; ");
  const cps = Object.values(k.portfolio.checkpoints||{}).map(c=>`${c.label} (${c.date}): ${Object.entries(c.parts).map(([p,v])=>p+" "+v+"%").join(", ")}`).join(" | ");
  const work = samples.slice(0,12).map(s=>`${s.date} ${s.skillName}: "${String(s.text||s.transcript||"").slice(0,160)}" feedback: ${String(s.feedback||"").slice(0,160)}`).join("\n");
  const prompt = `Write a parent narrative for a ${isFL(k)?"Florida ":""}homeschool portfolio and annual evaluation. The parent is writing about their child, grade ${k.grade}, English language arts this school year. Never use a name; say "my child" or "they".
DATA:
Activity by month: ${months||"just started"}
Standards: ${stds}
Checkpoints: ${cps||"none yet"}
Recent work:
${work||"none yet"}
Parent notes: ${k.notes||""}
Write 150 to 250 words in the parent's voice (first person, "they" for the child), warm and factual, in plain paragraphs. Describe strengths, growth and what they are working on next, with concrete examples from the data. Do not invent anything that is not in the data. Do not use hyphens, em dashes or level numbers. Plain text only.`;
  const {text} = await S.sample(prompt, {cache:false});
  return text.replace(/[*#]/g,"").trim();
}

// ---------- PDF packet ----------
function loadJsPDF(){
  if (window.jspdf) return Promise.resolve(window.jspdf.jsPDF);
  return new Promise((res, rej) => { const s = document.createElement("script"); s.src = (window.MMWL?.assets || "") + "vendor/jspdf.umd.min.js";
    s.onload = () => res(window.jspdf.jsPDF); s.onerror = () => rej(new Error("pdf library")); document.head.appendChild(s); });
}
async function blobToDataURL(id){
  try{ const r = await fetch("/_blob/"+id); if (!r.ok) return null; const b = await r.blob();
    return await new Promise(res => { const fr = new FileReader(); fr.onload = () => res(fr.result); fr.onerror = () => res(null); fr.readAsDataURL(b); }); }catch(e){ return null; }
}
async function buildPacket(k){
  const jsPDF = await loadJsPDF();
  const P = k.portfolio, {log, samples} = S.pf, g = k.grade||3;
  const doc = new jsPDF({unit:"pt", format:"letter"}); const W = 612, H = 792, M = 54; let y = M;
  const clean = s => String(s||"").replace(/[‘’]/g,"'").replace(/[“”]/g,'"').replace(/[–—]/g,", ").replace(/[^\x09\x0A\x0D\x20-\x7E\xA0-\xFF]/g,"");
  const need = h => { if (y + h > H - M){ doc.addPage(); y = M; } };
  const head = (t, size=16) => { need(size+16); doc.setFont("helvetica","bold"); doc.setFontSize(size); doc.text(clean(t), M, y); y += size + 8; };
  const para = (t, size=10.5, gap=4) => { doc.setFont("helvetica","normal"); doc.setFontSize(size); for (const line of doc.splitTextToSize(clean(t), W-2*M)){ need(size+3); doc.text(line, M, y); y += size+3; } y += gap; };
  const table = (cols, rows, widths) => { doc.setFontSize(9.5);
    const drawRow = (cells, bold) => { doc.setFont("helvetica", bold?"bold":"normal"); const wrapped = cells.map((c,i)=>doc.splitTextToSize(clean(c), widths[i]-6)); const h = Math.max(...wrapped.map(w=>w.length))*12+6;
      need(h); let x = M; wrapped.forEach((w,i)=>{ doc.text(w, x+3, y+11); x += widths[i]; }); doc.setDrawColor(210); doc.line(M, y+h, M+widths.reduce((a,b)=>a+b,0), y+h); y += h; };
    drawRow(cols, true); rows.forEach(r=>drawRow(r,false)); y += 10; };
  // cover
  y = 220; doc.setFont("helvetica","bold"); doc.setFontSize(26); doc.text(clean(S.pfName||k.name), W/2, y, {align:"center"}); y += 34;
  doc.setFont("helvetica","normal"); doc.setFontSize(14);
  [`Grade ${g}`, `School year ${P.schoolYear||""}`, "Home education program", "English Language Arts portfolio", "", "Homeschool portfolio and records"].forEach(t => { doc.text(clean(t), W/2, y, {align:"center"}); y += 22; });
  doc.setFontSize(10); doc.text(clean(`Prepared ${new Date().toLocaleDateString(undefined,{month:"long", day:"numeric", year:"numeric"})}`), W/2, H-80, {align:"center"});
  // narrative
  doc.addPage(); y = M; head("Parent narrative"); para(P.narrative || "(Parent narrative not written yet.)", 11, 10);
  // hours
  head("Hours and activities by month");
  const months = monthSummary(log);
  table(["Month","Tasks","Daily Quest time","Offline time","Main skills and activities"], months.map(([mk,o])=>[monthName(mk), String(o.tasks)+(o.untimed?` (${o.untimed} untimed)`:""), fmtMin(o.app), fmtMin(o.off), Object.entries(o.skills).sort((a,b)=>b[1]-a[1]).slice(0,5).map(([n])=>n).join(", ")+(o.offline.length?`${Object.keys(o.skills).length?"; ":""}away from the app: ${o.offline.slice(0,4).join(", ")}`:"")]), [90,62,78,72,202]);
  para("Daily Quest time is measured per task from the day the activity log started; earlier tasks are counted but untimed.", 8.5, 8);
  // standards
  doc.addPage(); y = M; head(isFL(k) ? `Florida B.E.S.T. ELA standards progress, grade ${g}` : `English language arts skills progress, grade ${g}`);
  table([isFL(k)?"Benchmark":"Area",isFL(k)?"Standard":"What it asks","Status","Date"], PF_STDS.filter(f=>BEST[f]).map(f=>{ const st = stdStatus(k,f); const gg = BEST[f][g]?g:[3,4,5,6].find(x=>BEST[f][x]); return [isFL(k)?`ELA.${gg}.${f}`:BEST[f].name, isFL(k)?`${BEST[f].name}: ${BEST[f][gg]}`:BEST[f][gg], STATUS_WORD[st.status||"none"], st.date||""]; }), [82,272,80,70]);
  // checkpoints
  const cps = P.checkpoints || {}; const parts = [...new Set(Object.values(cps).flatMap(c=>Object.keys(c.parts||{})))];
  head("Checkpoint results");
  if (parts.length){ table(["Part", ...SEASONS.map(s=>s.name+(cps[s.id]?` (${cps[s.id].date})`:""))], parts.map(p=>[p, ...SEASONS.map(s=>cps[s.id]?.parts?.[p]!=null?cps[s.id].parts[p]+"%":"")]), [150,118,118,118]);
    para("Each checkpoint uses the same format at grade level, without hints or lessons.", 8.5, 8); }
  else para("No checkpoints taken yet.");
  // samples
  doc.addPage(); y = M; head("Work samples");
  for (const grp of SAMPLE_GROUPS){
    const picks = pickSamples(samples, grp.id); if (!picks.length) continue;
    head(grp.name, 13);
    for (const s of picks){
      need(60); doc.setFont("helvetica","bold"); doc.setFontSize(10.5); doc.text(clean([s.date, s.code, s.title||s.skillName].filter(Boolean).join("  ·  ")), M, y); y += 15;
      if (s.prompt) para("Task: " + s.prompt, 9.5, 2);
      if (s.original) para("Sentence given: " + s.original, 9.5, 2);
      if (s.photoId){ const data = await blobToDataURL(s.photoId);
        if (data){ const props = doc.getImageProperties(data); const w = Math.min(320, W-2*M), h = w*props.height/props.width; need(h+10); doc.addImage(data, "JPEG", M, y, w, h); y += h + 8; }
        else para("(Photo could not be included.)", 9); }
      let body = s.transcript || s.text;
      if (body) para("Their work: " + body, 10.5, 2);
      if (s.feedback) para("Feedback they got: " + String(s.feedback).slice(0,320) + (String(s.feedback).length>320?"...":""), 9, 2);
      y += 10;
    }
  }
  return doc.output("blob");
}


// ====== Look back ======
function starsRow(score){ const n = starsFor(score); return `<span class="minis" aria-label="${n} stars">${[0,1,2].map(i=>STAR.replace('class="star"',`class="star ${i<n?"":"off"}"`)).join("")}</span>`; }
function fmtDay(d){ if (!d) return ""; const t = dayKey(); if (d===t) return "Today"; if (daysBetween(d,t)===1) return "Yesterday"; return new Date(d+"T12:00").toLocaleDateString(undefined,{weekday:"long", month:"short", day:"numeric"}); }
function viewPast(){
  const k = S.kid; setKidTheme(k.id);
  const list = k.recent||[];
  let lastDay = "", out = "";
  list.forEach((r,i) => {
    if (r.day !== lastDay){ out += `<h3 class="dayhead">${esc(fmtDay(r.day))}</h3>`; lastDay = r.day; }
    out += `<button class="pastrow" data-act="review" data-i="${i}" style="--sc:${STRAND_COLOR[SKILLS[r.skill]?.strand]||"#999"}">
      <span class="dot"></span><span class="pt"><b>${esc(r.title||SKILLS[r.skill]?.name||"Task")}</b><span class="muted small">${esc(SKILLS[r.skill]?.name||"")}</span></span>${starsRow(r.score||0)}</button>`;
  });
  const toResults = S.reviewBack==="done" && S.lastSession;
  return `${topbar(`<button class="link" data-act="${S.reviewBack==="parent"?"parent":toResults?"results":"kidhome"}">Back</button>${closeBtn()}`)}
  <div class="stack"><h1>Look back</h1>
  ${toResults ? `<div><button class="btn gold" data-act="results">Back to my results</button></div>` : ""}<p class="muted">Tap any task to see the question, your answer and the right answer.</p>
  ${out || `<div class="card"><p>Nothing here yet. Finish a task and it shows up here.</p></div>`}</div>`;
}
function reviewBody(r){
  const it = r.item, a = r.ans || {};
  if (!it) return `${r.response?`<div class="note k"><strong>Your answer</strong>${esc(r.response)}</div>`:""}${r.feedback?`<div class="note good"><strong>Feedback</strong>${esc(r.feedback)}</div>`:""}`;
  const letters = "ABCDEF";
  if (it.type==="mc"){
    const tried = a.tried||[];
    return `${it.passage?`<div class="passage">${richPassage(it.passage)}</div>`:""}<p class="question">${esc(it.question)}</p>
    <div class="choices">${it.choices.map((ch,i)=>{ const cls = i===it.answer?"right":tried.includes(i)?"wrong":""; const tag = i===it.answer?"Right answer":tried.includes(i)?"You picked this":"";
      return `<div class="choice ${cls}" style="animation:none"><b>${letters[i]}</b><span>${esc(ch)}${tag?`<br><span class="small" style="font-weight:700">${tag}</span>`:""}</span></div>`; }).join("")}</div>
    ${it.evidence ? `<div class="label">Part B</div><p class="question">${esc(it.evidence.question||"Which sentence best supports your answer?")}</p><div class="choices">${it.evidence.choices.map((ch,i)=>{ const bt = a.bTried||[]; const cls = i===it.evidence.answer?"right":bt.includes(i)?"wrong":""; return `<div class="choice quote ${cls}" style="animation:none"><b>${letters[i]}</b><span>${esc(ch)}${i===it.evidence.answer?`<br><span class="small" style="font-weight:700">Best proof</span>`:bt.includes(i)?`<br><span class="small" style="font-weight:700">You picked this</span>`:""}</span></div>`; }).join("")}</div>` : ""}
    ${it.why?`<div class="note k"><strong>Why</strong>${esc(it.why)}</div>`:""}`;
  }
  if (it.type==="fix"){
    return `<p>${esc(it.instructions||"")}</p><div class="label">The sentence with mistakes</div><div class="sentence">${esc(it.sentence)}</div>
    ${a.mode==="type" && a.typed!=null ? `<div class="label">What you wrote</div><div class="sentence" style="background:#fff;border-style:solid">${esc(a.typed)}</div>` : `<p class="muted">You fixed this one on paper.</p>`}
    <div class="label">The fixed sentence</div><div class="note good"><span class="diff">${wordDiff(it.sentence, it.answer)}</span></div>
    ${a.note?`<div class="note k">${esc(a.note)}</div>`:""}${it.why?`<div class="note k"><strong>Why</strong>${esc(it.why)}</div>`:""}`;
  }
  if (it.type==="dictation"){
    return `<div class="note k"><strong>${esc(it.pattern||"Spelling")}</strong>${esc(it.teach||"")}</div><div class="words">${it.words.map((w,i)=>{
      const typed = Array.isArray(a.typed) ? a.typed[i] : null;
      const ok = a.mode==="type" ? norm(typed).toLowerCase()===norm(w.word).toLowerCase() : a.marks?.[i]===1;
      const mapped = (w.graphemes?.length && w.graphemes.join("").toLowerCase()===w.word.toLowerCase()) ? w.graphemes.map(g=>`<span>${esc(g)}</span>`).join("") : `<span>${esc(w.word)}</span>`;
      return `<div class="wordrow"><span class="num">${i+1}</span><div><span class="map">${mapped}</span>${!ok && a.mode==="type" ? `<div class="small" style="color:var(--bad);font-weight:700">You wrote: ${esc(typed||"(blank)")}</div>`:""}</div><span class="${ok?"up":"down"}">${ok?"Yes":"Practice"}</span></div>`; }).join("")}</div>`;
  }
  const f = a.feedback;
  return `${it.passage?`<div class="passage">${richPassage(it.passage)}</div>`:""}${it.text?`<div class="copytext">${paras(it.text)}</div>`:""}
    <p class="question">${esc(it.prompt||it.instructions||"")}</p>
    ${a.typed && a.mode!=="paper" ? `<div class="label">What you wrote</div><div class="passage" style="background:#fff;border-style:solid;border-color:var(--line)">${paras(a.typed)}</div>` : f?.transcript ? `<div class="label">What we read on your paper</div><div class="passage" style="background:#fff;border-style:solid;border-color:var(--line)">${paras(f.transcript)}</div>` : `<p class="muted">You did this one on paper.</p>`}
    ${f ? `<div class="note good"><strong>What's working</strong>${esc(f.glow)}</div><div class="note warn"><strong>Next step</strong>${esc(f.grow)}</div>${f.tryThis?`<div class="note k"><strong>Try this</strong>${esc(f.tryThis)}</div>`:""}${f.handwriting?`<div class="note k"><strong>Handwriting tip</strong>${esc(f.handwriting)}</div>`:""}` : ""}
    ${r.revision ? `<div class="label">Your fix</div><div class="passage" style="background:#fff;border-style:solid;border-color:var(--line)">${paras(r.revision.response)}</div><div class="note good"><strong>After your fix</strong>${esc(r.revision.feedback)}</div>` : ""}
    ${it.example?`<div class="note k"><strong>A strong example</strong>${esc(it.example)}</div>`:""}`;
}
function viewReview(){
  const k = S.kid; setKidTheme(k.id);
  const list = k.recent||[], i = S.reviewIdx, r = list[i];
  if (!r){ S.view = "past"; return viewPast(); }
  return `${topbar(`<button class="link" data-act="past">All past tasks</button>${closeBtn()}`)}
  <div class="stack"><div class="taskcard">
    <div class="taskhead"><div class="spread"><span class="label">${esc(SKILLS[r.skill]?.name||"")} · ${esc(fmtDay(r.day))}</span>${starsRow(r.score||0)}</div><h2>${esc(r.title||"Task")}</h2></div>
    ${reviewBody(r)}
  </div>
  <div class="spread"><button class="btn ghost" data-act="review" data-i="${i+1}" ${i+1>=list.length?"disabled":""}>Older</button><button class="btn ghost" data-act="review" data-i="${i-1}" ${i<=0?"disabled":""}>Newer</button></div>
  ${S.reviewBack==="done" && S.lastSession ? `<div class="row" style="justify-content:center"><button class="btn gold big" data-act="results">Back to my results</button></div>` : ""}</div>`;
}

function viewDone(){
  const r = S.lastSession || {stars:0, ups:[]};
  return `${topbar(closeBtn())}
  <div class="center"><div class="bigstars">${STAR}${STAR}${STAR}</div>
  <h1>Quest complete!</h1><div class="trophy" id="starcount">+${S.doneShown?r.stars:0}</div><p class="muted" style="font-weight:700">stars earned${S.kid.streak>1?` · ${S.kid.streak} day streak`:""}</p>
  <div class="ups">${r.ups.map(u=>`<div><span>${esc(SKILLS[u.skill]?.name||u.skill)}</span><span class="${u.d>0.01?"up":u.d<-0.01?"down":"muted"}">${u.d>0.01?(Math.floor(u.to)>Math.floor(u.to-u.d)?"Level up to L"+Math.floor(u.to):"Getting stronger: "+Math.round((u.to-Math.floor(u.to))*100)+"% of the way to L"+(Math.floor(u.to)+1)):u.d<-0.01?"More practice coming":"Holding steady"}</span></div>`).join("")}</div>
  ${(S.sessBadges||[]).length ? `<div class="note k" style="text-align:left"><strong>New badges today</strong><div class="badgerow">${[...new Set(S.sessBadges)].map(id=>BADGE[id]).filter(Boolean).map(badgeChip).join("")}</div><div style="margin-top:8px"><button class="btn soft" data-act="gram">See them in Dragon Gram</button></div></div>` : ""}
  <p class="muted small">${S.prepping?"Getting tomorrow's quest ready in the background.":""}</p>
  <div class="row" style="justify-content:center"><button class="btn ghost" data-act="past">Look back at my answers</button><button class="btn gold" data-act="shop">Spend my stars</button><button class="btn big" data-act="kidhome">Done</button></div></div>`;
}

// ====== Report ======
function feel(s){ if (!s.n) return "none"; if (s.acc >= 0.8) return "easy"; if (s.acc >= 0.55) return "right"; return "tricky"; }
const FEEL = {easy:"Feels easy", right:"Just right", tricky:"Tricky", none:"Not tried yet"};
function gradeWord(k, lvl){ const d = lvl - (k.grade||4); return d >= 1 ? "above grade" : d <= -1 ? "below grade" : "at grade"; }
function reportHTML(k){
  const on = Object.entries(k.skills).filter(([sid,s]) => s.on && SKILLS[sid]);
  const groups = {easy:[], right:[], tricky:[], none:[]};
  const lowN = {}; for (const sid of on.map(o=>o[0])) lowN[sid] = (k.recent||[]).filter(r=>r.skill===sid).slice(0,5).filter(r=>(r.score||0) < 0.7).length;
  for (const [sid,s] of on){ let f = feel(s); if (s.n && f!=="tricky" && (lowN[sid] >= 2 || isWeak(k,sid))) f = "tricky"; groups[f].push([sid,s]); }
  groups.easy.sort((a,b)=>b[1].level-a[1].level); groups.tricky.sort((a,b)=>a[1].acc-b[1].acc);
  const tried = on.filter(([,s])=>s.n).length, tasks = on.reduce((a,[,s])=>a+s.n,0);
  const chip = ([sid,s]) => `<span class="rchip" style="--sc:${STRAND_COLOR[SKILLS[sid].strand]}"><b>${esc(SKILLS[sid].name)}</b><span>L${lvlLabel(s.level)} · ${gradeWord(k,s.level)}${s.n?` · ${s.n} done`:""}${lowN[sid]>=1 && s.acc>=0.55 ? ` · ${lowN[sid]} of last 5 under 70%` : ""}</span></span>`;
  const col = key => `<div class="rcol ${key}"><h4><span class="stat ${key}">${FEEL[key]}</span> <span class="muted small">${groups[key].length}</span></h4><div class="rchips">${groups[key].map(chip).join("") || `<span class="muted small">None right now</span>`}</div></div>`;
  // Florida standards for their grade
  const g = k.grade || 4;
  const fams = Object.keys(BEST).filter(f => BEST[f][g] || (f==="R.3.4" && g>=5));
  const rows = fams.map(f => {
    const sk = on.filter(([sid]) => SKILL_STD[sid]===f);
    const n = sk.reduce((a,[,s])=>a+s.n,0);
    const acc = n ? sk.reduce((a,[,s])=>a+s.acc*s.n,0)/n : 0;
    const status = !sk.length ? "off" : !n ? "none" : acc>=0.8 ? "easy" : acc>=0.55 ? "right" : "tricky";
    const gg = BEST[f][g] ? g : 6;
    return `<tr><td class="n"><b>ELA.${gg}.${f}</b>${gg!==g?`<br><span class="muted small">grade ${gg} preview</span>`:""}</td><td><b>${esc(BEST[f].name)}</b><br><span class="muted small">${esc(BEST[f][gg])}</span></td>
      <td class="small">${sk.length ? sk.map(([sid])=>esc(SKILLS[sid].name)).join(", ") : `<span class="muted">Not practiced in Daily Quest</span>`}</td>
      <td><span class="stat ${status}">${status==="off"?"Off":FEEL[status]}</span>${n?`<br><span class="muted small">${n} done</span>`:""}</td></tr>`;
  }).join("");
  const rep = k.report;
  return `<div class="card stack">
    ${weekReport(k)}
    ${bestWorkHTML(k)}
    <div class="spread"><h3>How it's going for ${esc(k.name)}</h3><span class="muted small">${tasks} tasks across ${tried} skills so far</span></div>
    <p class="muted small">"Feels easy" means they're getting about 80% or more right lately. "Tricky" means under about 55%, or two of their last five tasks in that skill scored under 70%, or it is one of this week's tough spots. Levels are compared to grade ${g}. With only a few tasks in a skill, treat it as a first look.</p>
    <div class="rgrid">${col("easy")}${col("right")}${col("tricky")}</div>
    ${groups.none.length ? `<p class="small"><b>Not tried yet:</b> ${groups.none.map(([sid])=>esc(SKILLS[sid].name)).join(", ")}</p>` : ""}
    <div class="note k"><strong>Written summary</strong>
      ${rep?.text ? `<div class="rtext">${paras(rep.text)}</div><p class="muted small" style="margin-top:8px">Written ${esc(fmtDay(rep.day))}</p>` : `<p>Daily Quest can read their recent answers and feedback and write up what's easy, what's tricky and any patterns it sees.</p>`}
      <div style="margin-top:10px"><button class="btn soft" data-act="preport" ${S.reportBusy?"disabled":""}>${S.reportBusy?"Writing...":rep?.text?"Write a fresh summary":"Write me a summary"}</button></div>
      ${S.reportErr?`<p class="small" style="color:var(--bad)">${esc(S.reportErr)}</p>`:""}
    </div>
    <h3>Florida B.E.S.T. standards, grade ${g}</h3>
    <div class="tablewrap"><table><thead><tr><th>Benchmark</th><th>What it asks</th><th>Practiced by</th><th>How it's going</th></tr></thead><tbody>${rows}</tbody></table></div>
    <p class="muted small">Benchmark wording is shortened in places. Once they're working a full level above grade in a standards skill, their tasks pull from the next grade's benchmark.</p>
  </div>`;
}
async function writeReport(k){
  const skills = Object.entries(k.skills).filter(([sid,s])=>s.on && s.n && SKILLS[sid]).map(([sid,s])=>`${SKILLS[sid].name} [${stdCode(k,sid)||"no FL code"}]: level ${lvlLabel(s.level)}, recent accuracy ${Math.round(s.acc*100)}%, ${s.n} tasks`).join("\n");
  const work = (k.recent||[]).slice(0,30).map(r=>`- ${r.day} | ${SKILLS[r.skill]?.name} | ${r.type} | score ${Math.round((r.score||0)*100)}% | task: ${(r.item?.prompt||r.item?.question||r.item?.instructions||r.title||"").slice(0,200)} | their answer: ${String(r.response||"").slice(0,300)} | feedback: ${String(r.feedback||"").slice(0,300)}`).join("\n");
  const prompt = `You are helping a homeschooling parent understand how their child is doing in an adaptive ELA practice app.
CHILD: ${k.name}, age ${k.age}, Florida grade ${k.grade}. Level numbers roughly equal US grade level.
SKILL STATS:
${skills || "none yet"}
RECENT WORK (newest first):
${work || "none yet"}
Write a short report for the parent, under 250 words, with these four headings on their own lines: What feels easy, What feels tricky, Patterns, Next steps.
Under each heading write 2 to 4 short plain sentences (no bullet symbols). Be specific: name the exact punctuation rule, spelling pattern or writing move, and quote their words briefly when it helps. Look for patterns such as missing parts of multi part directions versus true skill gaps. Only use what is in the data; say so when there is too little to tell. Warm, honest, teacher to teacher. Do not use hyphens or em dashes. Plain text only, no markdown symbols.`;
  const {text} = await S.sample(prompt, {cache:false});
  return text.replace(/[*#]/g,"").trim();
}

function viewParent(){
  const id = S.parentTab, k = S.kids[id]; setKidTheme(k ? id : null);
  const tabs = `<div class="tabs">${kidIds().map(t=>`<button class="${t===id?"on":""}" data-kid="${kidColor(t)}" data-act="ptab" data-id="${t}">${esc(S.kids[t]?.name||t)}</button>`).join("")}<button class="${id==="family"||!k?"on":""}" data-act="ptab" data-id="family">Family and privacy</button></div>`;
  if (!k) return `${topbar(kidIds().length ? `<button class="link" data-act="home">Back to kids</button>` : "")}<div class="stack"><h1>Grown-up dashboard</h1>${tabs}${familyHTML()}</div>`;
  const rows = STRANDS.map(st => {
    const sk = Object.entries(k.skills).filter(([sid]) => SKILLS[sid]?.strand===st.id && !SKILLS[sid].hidden && (SKILLS[sid].season!=="xmas" || (k.holidays||[]).includes("christmas")));
    if (!sk.length) return "";
    return `<tr class="strandrow" style="--sc:${STRAND_COLOR[st.id]||"#397e83"}"><td colspan="6"><span>${st.name}</span></td></tr>` + sk.map(([sid,s]) => `<tr>
      <td>${esc(SKILLS[sid].name)}</td>
      <td><input type="checkbox" class="tog" data-act="ptog" data-f="on" data-s="${sid}" ${s.on?"checked":""} aria-label="Practice ${esc(SKILLS[sid].name)}"></td>
      <td><input type="checkbox" class="tog" data-act="ptog" data-f="focus" data-s="${sid}" ${s.focus?"checked":""} aria-label="Focus on ${esc(SKILLS[sid].name)}"></td>
      <td class="n"><button class="step" data-act="plvl" data-s="${sid}" data-v="-0.5" aria-label="Lower level">-</button> <b>L${lvlLabel(s.level)}</b> <button class="step" data-act="plvl" data-s="${sid}" data-v="0.5" aria-label="Raise level">+</button></td>
      <td class="n">${s.n?Math.round(s.acc*100)+"%":"–"}</td><td class="n">${s.n}</td></tr>`).join("");
  }).join("");
  const work = (k.recent||[]).map((r,i) => `<details class="work"><summary><span><b>${esc(r.title||"")}</b> <span class="muted small">${esc(SKILLS[r.skill]?.name||"")}</span></span><span class="muted small">${esc(r.day||"")} · ${Math.round((r.score||0)*100)}%</span></summary>
    ${r.response?`<pre>${esc(r.response)}</pre>`:""}${r.feedback?`<pre>${esc(r.feedback)}</pre>`:""}${r.revision?`<div class="label">Their fix (${Math.round((r.revision.score||0)*100)}%)</div><pre>${esc(r.revision.response)}</pre><pre>${esc(r.revision.feedback)}</pre>`:""}${r.min?`<p class="muted small">About ${fmtMin(r.min)}</p>`:""}<div style="margin-top:8px"><button class="btn soft" data-act="preview" data-i="${i}">Open full task</button></div></details>`).join("") || `<p class="muted">Finished tasks show up here, including everything they write.</p>`;
  return `${topbar(`<button class="link" data-act="home">Back to kids</button>`)}
  <div class="stack">
    <h1>Grown-up dashboard</h1>
    ${whatsNew()}
    ${parentBanner()}
    ${tabs}
    <div class="ptabs">${[["report","Report"],["checkpoints","Checkpoints"],["portfolio","Portfolio"],["settings","Settings and skills"]].map(([v,n])=>`<button class="${(S.ptab2||"report")===v?"on":""}" data-act="ptab2" data-v="${v}">${n}</button>`).join("")}</div>
    ${(S.ptab2||"report")==="report" ? reportHTML(k) : ""}
    ${S.ptab2==="checkpoints" ? cpCard(k) : ""}
    ${S.ptab2==="portfolio" ? viewPortfolio(k) : ""}
    
    ${S.ptab2==="settings" ? `<div class="card stack setcard">
      <div class="sethead"><h3>${esc(k.name)}'s settings</h3><span class="muted small">Changes start with the next quest.</span></div>
      <section class="setsec" style="--sc:#397e83"><div class="setsechead"><span class="seticon">🎒</span><div><b>About ${esc(k.name)}</b><span>Grade sets where every skill starts. Levels then adjust on their own.</span></div></div>
      <div class="grid2">
        <div class="field"><label for="p-age">Age</label><input type="text" id="p-age" inputmode="numeric" value="${k.age}"></div>
        <div class="field"><label for="p-grade">Grade</label><select id="p-grade">${[1,2,3,4,5,6,7,8].map(n=>`<option value="${n}" ${n===k.grade?"selected":""}>Grade ${n}</option>`).join("")}</select></div>
        <div class="field"><label for="p-per">Tasks per quest</label><select id="p-per">${[3,4,5,6,7,8,9,10].map(n=>`<option ${n===k.perSession?"selected":""}>${n}</option>`).join("")}</select></div>
      </div></section>
      <section class="setsec" style="--sc:#ed758a"><div class="setsechead"><span class="seticon">📚</span><div><b>Learning supports</b><span>How much help ${esc(k.name)} gets before and during tasks.</span></div></div>
      <div class="field"><label for="p-lesson">Mini lessons before tasks</label><select id="p-lesson">
        <option value="always" ${k.lessonMode==="always"?"selected":""}>Before every task</option>
        <option value="auto" ${k.lessonMode==="auto"?"selected":""}>Only for new, tricky or tough spot skills</option>
        <option value="off" ${k.lessonMode==="off"?"selected":""}>Off</option></select></div>
      <div class="field"><label for="p-scaf">Writing organizer boxes</label><select id="p-scaf">
        <option value="boxes" ${k.scaffold==="boxes"?"selected":""}>For all longer writing (each skill moves to a plain box once they do well)</option>
        <option value="essay" ${k.scaffold!=="boxes"?"selected":""}>Only for multi paragraph essays</option></select></div>
      <div class="grid2">
        <div class="field"><label for="p-minopen">Words before a writing answer can be sent</label><input type="text" id="p-minopen" inputmode="numeric" value="${k.minOpen>0?k.minOpen:""}" placeholder="${MIN_OPEN_BY_G[clamp(k.grade||3,1,8)]} (grade ${k.grade||3} default)"></div>
        <div class="field"><label for="p-mindet">Words in each Detail box</label><input type="text" id="p-mindet" inputmode="numeric" value="${k.minDetail>0?k.minDetail:""}" placeholder="${MIN_DETAIL_BY_G[clamp(k.grade||3,1,8)]} (grade ${k.grade||3} default)"></div>
      </div>
      <div class="field"><label for="p-boost">Reading challenge (passages harder than their skill level)</label><select id="p-boost">${[[0,"None"],[1,"+1 grade level"],[2,"+2 grade levels"],[3,"+3 grade levels"]].map(([n,t])=>`<option value="${n}" ${(k.readBoost||0)===n?"selected":""}>${t}</option>`).join("")}</select></div>
      </section>
      ${mixSection(k)}
      ${projSection(k)}
      <section class="setsec" style="--sc:#e0a91a"><div class="setsechead"><span class="seticon">💡</span><div><b>Interests and notes</b><span>Passages and writing prompts are themed around what ${esc(k.name)} loves.</span></div></div>
      <div class="field"><label for="p-int">Interests (no names or places)</label><input type="text" id="p-int" value="${esc(k.interests)}" placeholder="For example: horses, space, baking, soccer"></div>
      <div class="field"><label for="p-notes">Notes for Daily Quest (what to push, what to avoid)</label><textarea id="p-notes" style="min-height:90px" placeholder="For example: needs more practice with commas, avoid scary stories">${esc(k.notes)}</textarea></div>
      </section>
      <section class="setsec" style="--sc:#8f6bd6"><div class="setsechead"><span class="seticon">🎉</span><div><b>Holidays your family celebrates</b><span>Tasks are themed around a checked holiday in the two weeks before it. Unchecked holidays never come up.</span></div></div>
      ${holidayChecks(k, "p")}
      <div class="field"><label for="p-trad">Other holidays or family traditions (optional, no names)</label><input type="text" id="p-trad" value="${esc(k.traditions||"")}" placeholder="For example: Diwali, baking cookies with grandma, a birthday trip"></div>
      </section>
      <section class="setsec" style="--sc:#5e9b6a"><div class="setsechead"><span class="seticon">🗺️</span><div><b>Standards</b><span>What the skills progress chart and portfolio line up to.</span></div></div>
      <div class="field"><label for="p-std">Standards</label><select id="p-std">
        <option value="none" ${k.stdSet!=="fl"?"selected":""}>General grade-level goals</option>
        <option value="fl" ${k.stdSet==="fl"?"selected":""}>Florida B.E.S.T. benchmarks</option></select></div>
      </section>
      <section class="setsec" style="--sc:#4f86c6"><div class="setsechead"><span class="seticon">🐉</span><div><b>Dragon shop</b><span>Stars from finished tasks buy dragon outfits and extras.</span></div></div>
      <label class="check"><input type="checkbox" id="p-lock" ${k.lockShop!==false?"checked":""}><span><b>Lock the dragon shop until the day's quest is done</b> (school days only).</span></label>
      <div class="fadeset"><label class="check"><input type="checkbox" id="p-fadeon" ${k.fadeDays>0?"checked":""}><span><b>Stars fade if they aren't spent</b> after
        <select id="p-fadedays" aria-label="Daily Quest days before stars fade">${[5,10,15,20].map(n => `<option value="${n}" ${(k.fadeDays>0?k.fadeDays:10)===n?"selected":""}>${n}</option>`).join("")}</select> Daily Quest days</span></label>
        <p class="small muted">This stops saving up stars forever. Only days ${esc(k.name)} finishes a quest count, so weekends, sick days and breaks never use stars up. When you turn it on, the stars they have now get a full fresh window. ${esc(k.name)} sees a warning 2 Daily Quest days before any stars fade.${k.fadeDays>0 ? ` Stars faded so far: ${k.faded||0}.` : ""}</p></div>
      </section>
      <div class="row"><button class="btn" data-act="psave">Save settings</button><button class="btn ghost" data-act="pfresh">Build a fresh quest</button><span class="muted small" id="psaved"></span></div>
    </div>
    <div class="card skillscard"><div class="spread"><h3>Skills</h3><span class="muted small">Level is roughly grade level. It moves on its own; nudge it if it's off.</span></div>
      <div class="tablewrap"><table><thead><tr><th>Skill</th><th>On</th><th>Focus</th><th>Level</th><th>Lately</th><th>Done</th></tr></thead><tbody>${rows}</tbody></table></div></div>
    <div class="card"><h3>Recent work</h3>${work}</div>` : ""}
  </div>`;
}

// ====== Weekly writing project: Plan, Draft 1, Draft 2, Revise, Edit and publish (one step a day) ======
const PROJ_STEPS = ["Plan", "Draft part 1", "Draft part 2", "Revise", "Edit and publish"];
const PROJ_GENRES = [
  {id:"opinion", name:"Opinion piece", fam:"C.1.3", topics:["Should kids get to plan dinner one night a week?","What is the best season of the year?","Should every family have a pet?"],
   plan:[["opinion","My opinion","What do you think? Say it in one clear sentence."],["r1","Reason 1","What is your first reason?"],["d1","Detail for reason 1","What example, fact or little story shows reason 1 is true?",1],
         ["r2","Reason 2","What is your second reason?"],["d2","Detail for reason 2","What example, fact or little story shows reason 2 is true?",1],["close","Closing","How will you remind your reader of your opinion?"]],
   parts:[["opinion","r1","d1"],["r2","d2","close"]], partJob:["Write your opinion and your first reason with its detail.","Write your second reason with its detail, then your closing."]},
  {id:"narrative", name:"Story", fam:"C.1.2", topics:["A day when everything went backwards","The mystery of the missing sneaker","An animal that could talk for one day"],
   plan:[["chars","Characters","Who is your main character? What do they look like and care about?"],["setting","Setting","Where and when does it happen? What can you see and hear there?",1],["begin","Beginning","How does the story start? What is the problem?"],
         ["e1","Event 1","What happens first? What does your character do and say?",1],["e2","Event 2","What happens next? How does it get more exciting?",1],["end","Ending","How is the problem solved? How does your character feel?"]],
   parts:[["chars","setting","begin","e1"],["e2","end"]], partJob:["Write the beginning: introduce your character, the setting and the problem, then the first event.","Write the middle and the end: the next event, and how the problem gets solved."]},
  {id:"informational", name:"Informational piece", fam:"C.1.4", topics:["How to take care of a garden","All about an animal you love","How a favorite food is made"],
   plan:[["topic","Topic","What are you teaching your reader about?"],["f1","Big idea 1","What is the first big thing to know?"],["d1","Details for idea 1","What facts, numbers or examples explain idea 1?",1],
         ["f2","Big idea 2","What is the second big thing to know?"],["d2","Details for idea 2","What facts, numbers or examples explain idea 2?",1],["close","Closing","What do you want your reader to remember?"]],
   parts:[["topic","f1","d1"],["f2","d2","close"]], partJob:["Write your introduction and your first big idea with its details.","Write your second big idea with its details, then your closing."]},
];
const projGenre = p => PROJ_GENRES.find(g => g.id===p?.genre) || PROJ_GENRES[0];
const weekOf = d => weekKey(new Date((d||dayKey())+"T12:00"));
const PROJ_EDIT = ["Every sentence starts with a capital letter.","Names and the word I have capitals.","Every sentence ends with . ? or !","Commas go in lists and after words like First or Then.","I fixed words I wasn't sure how to spell.","My writing is in paragraphs."];
function projEligible(k, day){
  if (k.projOn===false || k.projPaused || (k.grade||3) < 2) return false;
  const p = k.project; day = day || dayKey();
  if (!p) return true;
  if (p.done) return weekOf(day) !== p.week;
  return p.lastStepDay !== day;
}
function ensureProject(k){
  let p = k.project;
  if (!p || (p.done && weekKey() !== p.week)){
    const last = p ? PROJ_GENRES.findIndex(g => g.id===p.genre) : -1;
    p = k.project = {id:Date.now(), week:weekKey(), genre:PROJ_GENRES[(last+1)%PROJ_GENRES.length].id, step:0, topics:[], topic:"", plan:{}, d1:"", d2:"", revised:"", jobs:[], title:"", final:"", lastStepDay:"", done:false};
    k.projCount = (k.projCount||0) + 1;
  }
  return p;
}
function projPlanNotes(p, keys){
  const G = projGenre(p);
  return `<div class="plannotes"><div class="pnhead">📝 Your plan notes</div>${G.plan.filter(x => keys.includes(x[0])).map(([key,label]) => `<div class="pn"><b>${esc(label)}</b><span>${esc(p.plan[key]||"")}</span></div>`).join("")}</div>`;
}
function taskProj(it){
  const k = S.kid, p = ensureProject(k), G = projGenre(p), step = RT.projStep ?? p.step, mo = minOpen(k), md = minDetail(k);
  const head = `<div class="projsteps">${PROJ_STEPS.map((n,i) => `<span class="${i<step||(i===step&&RT.finished)?"done":i===step?"now":""}"><b>${i+1}</b>${esc(n)}</span>`).join("")}</div>
    <div class="note k"><strong>This week's ${esc(G.name.toLowerCase())}${p.topic ? ": "+esc(p.topic) : ""}</strong>You do one step each day. On the last step you publish it for your Dragon Gram.</div>`;
  if (RT.finished) return head + `<div class="note good pop"><strong>${esc(RT.projMsg||"Step done!")}</strong>${step+1 < PROJ_STEPS.length ? `Next time: ${esc(PROJ_STEPS[step+1])}.` : "You're a published author!"}</div>`;
  if (step===0){
    if (!p.topics.length && !RT.topicBusy) loadProjTopics(k, p);
    const topics = p.topics.length ? p.topics : G.topics, cur = RT.pTopic ?? p.topic ?? "";
    return head + stepsCard(`Pick a topic for your ${G.name.toLowerCase()}. Then fill in every box of your plan. Short notes are fine, but the Detail boxes need at least ${md} words each.`) + `
    <div class="sec qbox">${secTag("💡","Choose your topic")}${RT.topicBusy ? `<p class="muted">Finding topics you'll like...</p>` : ""}
      <div class="topicpick">${topics.map((t,i) => `<label class="topicopt ${cur===t?"on":""}"><input type="radio" name="ptopic" value="${esc(t)}" ${cur===t?"checked":""} data-act="ptopic"><span>${esc(t)}</span></label>`).join("")}</div>
      <div class="field"><label for="ptopicown">Or write your own topic</label><input type="text" id="ptopicown" value="${topics.includes(cur)?"":esc(cur)}" placeholder="Your own idea"></div></div>
    <div class="sec writebox">${secTag("📝","Plan it")}${G.plan.map(([key,label,q,det]) => `<div class="orgslot ${det?"detailslot":""}"><label for="pp-${key}"><span>${esc(label)}</span>${det?`<span class="dmin">at least ${md} words</span>`:""}</label><div class="small ${det?"dq":"muted"}">${det?"🔍 ":""}${esc(q)}</div><textarea id="pp-${key}" class="grow pplan" data-k="${key}" data-det="${det?1:0}" rows="1">${esc(p.plan[key]||"")}</textarea><div class="small orgmsg" id="pm-${key}">${det && p.plan[key] && wc(p.plan[key])<md ? wcLine(p.plan[key], md) : ""}</div></div>`).join("")}</div>
    ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
    <div class="row"><button class="btn big" id="projbtn" data-act="projdone" ${projReady(k)?"":"disabled"}>I'm done planning</button></div>`;
  }
  if (step===1 || step===2){
    const part = step-1, key = part ? "d2" : "d1", v = RT.typed ?? p[key] ?? "";
    return head + stepsCard(`${G.partJob[part]} Use your plan notes under the box. Write at least ${mo} words.`) + `
    ${part ? `<details class="sofar"><summary class="link">Read what you wrote last time</summary><div class="passage">${paras(p.d1)}</div></details>` : ""}
    ${writeBox(`<textarea id="projtext" class="lined grow" rows="6" placeholder="Start writing here">${esc(v)}</textarea><div class="wcount" id="wcount">${wcLine(v, mo)}</div>${projPlanNotes(p, G.parts[part])}`, `Draft part ${part+1}`)}
    <div class="convbox" id="convbox">${convHTML(v)}</div>
    ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
    <div class="row"><button class="btn big" id="projbtn" data-act="projdone" ${wc(v)>=mo?"":"disabled"}>Finish this part</button></div>`;
  }
  if (step===3){
    if (!p.jobs.length && !RT.jobBusy) loadProjJobs(k, p);
    const orig = [p.d1, p.d2].filter(Boolean).join("\n\n"), v = RT.typed ?? (p.revised || orig);
    const jobs = p.jobs.length ? p.jobs : [];
    return head + stepsCard(`Revising means making your writing better by adding and changing words. Do each revision job below right in your draft. You need to add words before you can finish.`) + `
    <div class="sec gatebox">${secTag("🛠️","Revision jobs")}${RT.jobBusy && !jobs.length ? `<p class="muted">Reading your draft to find the best jobs...</p>` : jobs.map((j,i) => `<label class="check"><input type="checkbox" class="gate" data-i="${i}" ${RT.gate?.[i]?"checked":""}><span>${esc(j)}</span></label>`).join("")}</div>
    ${writeBox(`<textarea id="projtext" class="lined grow" rows="10">${esc(v)}</textarea><div class="wcount" id="wcount">${projRevCount(v, orig)}</div>`, "Your whole draft")}
    ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
    <div class="row"><button class="btn big" id="projbtn" data-act="projdone" ${projReady(k)?"":"disabled"}>I'm done revising</button></div>`;
  }
  const v = RT.typed ?? (p.final || p.revised || "");
  return head + stepsCard(`Last step! Edit your writing for capitals, punctuation and spelling, check off each item, give it a title, then publish it.`) + `
    <div class="field"><label for="projtitle"><b>Title</b></label><input type="text" id="projtitle" value="${esc(RT.pTitle ?? p.title ?? "")}" placeholder="A great title"></div>
    ${writeBox(`<textarea id="projtext" class="lined grow" rows="10">${esc(v)}</textarea>`, "Edit it")}
    <div class="convbox" id="convbox">${convHTML(v)}</div>
    ${gateList(PROJ_EDIT, "Read it slowly and check each one off.")}
    ${RT.err?`<div class="note bad">${esc(RT.err)}</div>`:""}
    <div class="row"><button class="btn big" id="projbtn" data-act="projdone" ${projReady(k)?"":"disabled"}>📚 Publish it</button></div>`;
}
const projRevCount = (v, orig) => { const add = wc(v) - wc(orig); return `<span class="${add>0?"ok":""}">${add>0 ? `You added ${add} word${add===1?"":"s"} ✓` : "Add words to make it better"}</span>`; };
function projReady(k){
  const p = k.project; if (!p) return false;
  const step = RT.projStep ?? p.step;
  if (step===0){
    const topic = (RT.pTopic ?? p.topic ?? "").trim(); if (!topic) return false;
    return projGenre(p).plan.every(([key,,,det]) => { const t = p.plan[key]||""; return det ? wc(t) >= minDetail(k) : wc(t) >= 2; });
  }
  if (step===1 || step===2) return wc(RT.typed ?? p[step===1?"d1":"d2"]) >= minOpen(k);
  if (step===3){ const orig = [p.d1, p.d2].filter(Boolean).join("\n\n"); return p.jobs.length > 0 && wc(RT.typed ?? (p.revised || orig)) > wc(orig) && gateDone(p.jobs); }
  return !!String(RT.pTitle ?? p.title ?? "").trim() && wc(RT.typed ?? (p.final || p.revised)) > 0 && gateDone(PROJ_EDIT);
}
function projUpdate(){
  const c = S.kid?.current, it = c?.items?.[c.idx]; if (!it || it.type!=="proj" || RT.finished) return;
  const b = document.getElementById("projbtn"); if (b) b.disabled = !!RT.busy || !projReady(S.kid);
}
async function loadProjTopics(k, p){
  if (!S.sample) return;
  RT.topicBusy = true; const myRT = RT, G = projGenre(p);
  try{
    const out = await S.sample.json(`Give 3 kid-friendly topics for a ${G.name.toLowerCase()} that ${k.name}, grade ${k.grade||3}, would love to write about. Theme them around: ${k.interests||"everyday kid life"}. All original, no copyrighted characters, no real people, nothing scary. Each one under 12 words: ${G.id==="opinion" ? "a question kids can take a side on" : G.id==="narrative" ? "a story idea" : "a How to or All about topic they could explain"}. No em dashes. Reply with only a JSON array of 3 strings.`, {modelTier:"quick", cache:false, timeoutMs:60000});
    const list = (Array.isArray(out) ? out : []).map(x => String(x||"").trim()).filter(Boolean).slice(0,3);
    if (list.length===3){ p.topics = list; saveKid(k); }
  }catch(e){}
  myRT.topicBusy = false; if (RT===myRT && !RT.finished) render();
}
async function loadProjJobs(k, p){
  RT.jobBusy = true; const myRT = RT, G = projGenre(p), draft = [p.d1, p.d2].filter(Boolean).join("\n\n");
  const fallback = ["Find a sentence that tells, and add a detail that shows what it looked, sounded or felt like.", "Add one more fact, example or reason where your writing is thin.", "Change one plain word (good, fun, nice, big) to a stronger, more exact word.", "Add a linking word like First, Also, Next or Finally to connect two ideas."];
  let jobs = null;
  if (S.sample){ try{
    const out = await S.sample.json(`Here is a grade ${k.grade||3} child's draft ${G.name.toLowerCase()} about "${p.topic}".\n"""${draft.slice(0,3000)}"""\nGive 3 or 4 short revision jobs made just for this draft. Each job quotes a few words from one of their sentences and says exactly what to ADD or change (a detail that shows, a fact or example, a stronger word, a linking word, a better ending). Revising means adding and improving, not fixing spelling. Talk to them as "you", in kid words, under 30 words each. No em dashes. Reply with only a JSON array of strings.`, {modelTier:"quick", cache:false, timeoutMs:60000});
    const list = (Array.isArray(out) ? out : []).map(x => String(x||"").trim()).filter(Boolean).slice(0,4);
    if (list.length >= 3) jobs = list;
  }catch(e){} }
  p.jobs = jobs || fallback; saveKid(k);
  myRT.jobBusy = false; if (RT===myRT && !RT.finished) render();
}
async function projDone(k, it){
  const p = k.project, step = RT.projStep ?? p.step, G = projGenre(p);
  if (!projReady(k)){ RT.err = "Finish every part first."; render(); return; }
  const orig = [p.d1, p.d2].filter(Boolean).join("\n\n");
  const text = RT.typed ?? (step===1 ? p.d1 : step===2 ? p.d2 : step===3 ? (p.revised || orig) : (p.final || p.revised || "")) ?? "";
  if (step>0){ const pi = personalInfo(text); if (pi){ RT.err = personalMsg(pi); render(); return; } }
  RT.projPublished = false;
  if (step===0){ p.topic = (RT.pTopic ?? p.topic).trim().slice(0,140); RT.projMsg = "Your plan is ready!"; }
  else if (step===1){ p.d1 = text; RT.projMsg = "Part 1 of your draft is done!"; }
  else if (step===2){ p.d2 = text; RT.projMsg = "Your whole draft is done!"; }
  else if (step===3){ p.revised = text; RT.projMsg = "Your revision made it stronger!"; }
  else {
    p.final = text; p.title = String(RT.pTitle ?? p.title).trim().slice(0,90); p.done = true; p.publishedDay = dayKey();
    RT.projMsg = "Published! It's on your Dragon Gram now."; RT.projPublished = true;
    bump(k, "published");
  }
  p.step = step + 1; p.lastStepDay = dayKey();
  it.title = `Writing project: ${PROJ_STEPS[step]}`; it._fam = G.fam;
  if (RT.projPublished){ it.prompt = `Weekly writing project (${G.name}): ${p.topic}`; it.title = p.title; }
  RT.typed = step===4 ? p.final : step===0 ? G.plan.map(([key,label]) => `${label}: ${p.plan[key]||""}`).join("\n") : text;
  await finishTask(1, RT.typed, "");
  if (RT.projPublished){ // the published piece goes to the top of the Dragon Gram
    k.album = k.album || [];
    k.album.unshift({id: Date.now()+7, day: dayKey(), pub:{title:p.title, text:p.final.slice(0,4000), genre:G.name}, bg: GRAM_BGS[k.album.length % GRAM_BGS.length], cap:`I published my ${G.name.toLowerCase()}!`, liked:false});
    k.album = k.album.slice(0,80); await saveKid(k);
  }
}
function pubPost(k, po, vis, me, sis){
  const t = po.pub.text || "";
  return `<article class="post"><div class="phead"><span class="pav">${dragonSVG(k.look,40)}</span><b>${esc(gramHandle(k))}</b><span class="muted small">${esc(fmtDay(po.day))}</span></div>
    <div class="pubpage"><div class="pubtag">📚 Published ${esc(po.pub.genre||"writing")}</div><div class="pubtitle">${esc(po.pub.title||"My writing")}</div><div class="pubtext">${paras(t.length > 900 ? t.slice(0,900)+"..." : t)}</div><div class="pubby">by ${esc(gramHandle(k))}</div></div>
    <div class="pact">${vis ? (()=>{ const on = !!me.likesGiven?.[k.id]?.includes(po.id); return `<button class="heart ${on?"on":""}" data-act="sisterlike" data-id="${po.id}" aria-label="Like">${on?"♥":"♡"}</button>`; })()
      : `<button class="heart ${po.liked?"on":""}" data-act="gramlike" data-id="${po.id}" aria-label="Like">${po.liked?"♥":"♡"}</button>${sis?.likesGiven?.[me.id]?.includes(po.id) ? `<span class="small" style="font-weight:800">${esc(sis.name)} liked this</span>` : ""}`}</div>
    <p class="pcap"><b>${esc(gramHandle(k))}</b> ${esc(po.cap)} <span class="muted">#publishedauthor</span></p></article>`;
}
function projSection(k){
  const p = k.project, G = p ? projGenre(p) : null, on = k.projOn!==false;
  const status = !p ? "The first project starts with the next quest." : p.done ? `Last published: ${esc(p.title||G.name)} (${esc(fmtDay(p.publishedDay))}). The next project starts the week after.` : `This week: ${esc(G.name.toLowerCase())}${p.topic?` about "${esc(p.topic)}"`:""}, step ${Math.min(p.step+1,5)} of 5 (${esc(PROJ_STEPS[Math.min(p.step,4)])}).`;
  return `<section class="setsec" style="--sc:#c2577a"><div class="setsechead"><span class="seticon">📚</span><div><b>Weekly writing project</b><span>One step a day takes one slot in the quest: plan, draft part 1, draft part 2, revise, then edit and publish. Opinion, story and informational take turns each week.</span></div></div>
    <label class="check"><input type="checkbox" id="p-proj" ${on?"checked":""}><span><b>Include the weekly writing project</b></span></label>
    <label class="check"><input type="checkbox" id="p-projpause" ${k.projPaused?"checked":""}><span><b>Pause it for now</b> (it picks up where ${esc(k.name)} left off)</span></label>
    <p class="small muted">${status}</p></section>`;
}
document.addEventListener("input", ev => {
  const t = ev.target, k = S.kid, c = k?.current, it = c?.items?.[c.idx];
  if (!it || it.type!=="proj" || RT.finished || !k.project) return;
  if (t.classList?.contains("pplan")){ k.project.plan[t.dataset.k] = t.value; const m = document.getElementById("pm-"+t.dataset.k); if (m) m.innerHTML = t.dataset.det==="1" && t.value.trim() && wc(t.value) < minDetail(k) ? wcLine(t.value, minDetail(k)) : ""; }
  else if (t.id==="ptopicown"){ RT.pTopic = t.value; document.querySelectorAll('input[name="ptopic"]').forEach(r => { r.checked = false; r.closest(".topicopt")?.classList.remove("on"); }); }
  else if (t.id==="projtitle") RT.pTitle = t.value;
  else if (t.id==="projtext"){ RT.typed = t.value; const p = k.project, st = RT.projStep ?? p.step;
    const w = document.getElementById("wcount"); if (w) w.innerHTML = st===3 ? projRevCount(t.value, [p.d1, p.d2].filter(Boolean).join("\n\n")) : wcLine(t.value, minOpen(k));
    const cb = document.getElementById("convbox"); if (cb) cb.innerHTML = convHTML(t.value);
  }
  else return;
  projUpdate(); clearTimeout(S.projSaveT); S.projSaveT = setTimeout(() => saveKid(k), 1500);
});

// ====== Update banner: shows only after a grown-up clicks "Tell families to refresh" in the admin page ======
const ANN0 = (window.MMWL?.announce?.id) || 0;
function noteAnnounce(id){ if (id && id > ANN0 && !S.updateReady){ S.updateReady = id; if (safeForBanner()) render(); } }
const safeForBanner = () => S.view!=="task" || !!RT.finished;
const updateBanner = () => S.updateReady && safeForBanner() ? `<div class="updbanner"><span>✨ <b>Daily Quest got an update!</b> Tap to get it. You'll come right back here.</span><button class="btn soft" data-act="doupdate">Get the update</button></div>` : "";
function whatsNew(){
  const a = window.MMWL?.announce; if (!a?.id || !a.notes) return "";
  let seen = 0; try{ seen = +localStorage.getItem("mmwl_seen_notes") || 0; }catch(e){}
  if (seen >= a.id) return "";
  const lines = a.notes.split(/\n+/).map(x => x.trim()).filter(Boolean);
  return `<div class="card whatsnew"><div class="spread"><h3>What's new in Daily Quest</h3><span class="muted small">${esc(a.day||"")}</span></div><ul>${lines.map(l => `<li>${esc(l)}</li>`).join("")}</ul><div><button class="btn soft" data-act="seennotes">Got it</button></div></div>`;
}

// ====== Daily mix settings ======
const STRAND_SHORT = {spell:"Spelling", gram:"Grammar and punctuation", read:"Reading and vocabulary", deep:"Deep reading", trick:"Spot the trick", std:"Standards practice", kitchen:"Kitchen smarts", write:"Writing", paper:"Listen and write"};
const CP_STRAND = {"Reading: stories":"read", "Reading: nonfiction":"read", "Vocabulary":"read", "Spelling":"spell", "Conventions":"gram", "Writing":"write"};
function mixSuggestion(k){
  const cps = k.portfolio?.checkpoints || {}, last = [...SEASONS].reverse().map(s => cps[s.id]).find(Boolean);
  if (!last) return null;
  const low = Object.entries(last.parts||{}).filter(([p,v]) => CP_STRAND[p] && v < 75).sort((a,b) => a[1]-b[1]);
  if (!low.length) return {last, none:true};
  const strands = [...new Set(low.map(([p]) => CP_STRAND[p]))].slice(0, 2);
  const pri = (last.missed||[]).filter(id => k.skills[id]?.on && SKILLS[id] && !SKILLS[id].hidden).slice(0, 3);
  return {last, low: low.slice(0,2), strands, pri};
}
function mixSection(k){
  const mix = mixOf(k), on = STRANDS.filter(st => Object.entries(k.skills).some(([id,s]) => s.on && SKILLS[id]?.strand===st.id && !SKILLS[id].hidden));
  const sug = mixSuggestion(k);
  const opts = (cur, list, none) => `<option value="0">${none}</option>` + list.map(n => `<option value="${n}" ${cur===n?"selected":""}>${n}</option>`).join("");
  const skillOpts = cur => `<option value="">None</option>` + Object.entries(k.skills).filter(([id,s]) => s.on && SKILLS[id] && !SKILLS[id].hidden).map(([id]) => `<option value="${id}" ${cur===id?"selected":""}>${esc(SKILLS[id].name)}</option>`).join("");
  return `<section class="setsec" style="--sc:#2f9e8f"><div class="setsechead"><span class="seticon">🎯</span><div><b>Daily mix and focus</b><span>Choose how each quest is balanced. Leave a box on "Any" to let Daily Quest decide.</span></div></div>
    ${sug && !sug.none ? `<div class="mixsug"><b>Suggested from the ${esc(sug.last.label.toLowerCase())}:</b> ${sug.low.map(([p,v]) => `${esc(p)} was ${v}%`).join(" and ")}. Try ${sug.strands.map(st => `2 ${esc(STRAND_SHORT[st].toLowerCase())} tasks`).join(" and ")} in every quest${sug.pri.length ? `, with ${sug.pri.map(id => esc(SKILLS[id].name)).join(", ")} as priority skills` : ""}.
      <div style="margin-top:8px"><button class="btn soft" data-act="mixsug">Use this suggestion</button></div></div>`
      : sug?.none ? `<div class="mixsug">Every part of the ${esc(sug.last.label.toLowerCase())} was 75% or higher, so no focus is needed right now.</div>`
      : `<p class="small muted">After a checkpoint, a suggested focus shows here.</p>`}
    <div class="tablewrap"><table class="mixtable"><thead><tr><th>Strand</th><th>Tasks in every quest</th><th>At most</th><th>Lesson first</th></tr></thead><tbody>
    ${on.map(st => `<tr><td><b>${esc(STRAND_SHORT[st.id]||st.name)}</b></td>
      <td><select id="mq-${st.id}" aria-label="Tasks in every quest">${opts(mix.quota?.[st.id]||0, [1,2,3], "Any")}</select></td>
      <td><select id="mc-${st.id}" aria-label="At most">${opts(mix.cap?.[st.id]||0, [1,2,3,4], "2 (usual)")}</select></td>
      <td><input type="checkbox" class="tog" id="ml-${st.id}" ${(mix.lessonFirst||[]).includes(st.id)?"checked":""} aria-label="Always teach a lesson first"></td></tr>`).join("")}
    </tbody></table></div>
    <div class="field"><label>Priority skills (they come first, up to two per quest)</label><div class="grid3">${[0,1,2].map(i => `<select id="mp-${i}" aria-label="Priority skill ${i+1}">${skillOpts((mix.priority||[])[i]||"")}</select>`).join("")}</div></div>
  </section>`;
}
function readMix(kk){
  const quota = {}, cap = {}, lessonFirst = [];
  for (const st of STRANDS){
    const q = +($("#mq-"+st.id)?.value||0), c = +($("#mc-"+st.id)?.value||0);
    if (q > 0) quota[st.id] = q; if (c > 0) cap[st.id] = c;
    if ($("#ml-"+st.id)?.checked) lessonFirst.push(st.id);
  }
  const priority = [0,1,2].map(i => $("#mp-"+i)?.value).filter(Boolean);
  kk.mix = {quota, cap, priority: [...new Set(priority)], lessonFirst};
}

// ====== Task flow ======
function startRT(it){
  const k = S.kid;
  { const c = k.current; if (c && !c.checkpoint && !k.next && c.items && c.idx >= c.items.length - 1 && !S.prepping) setTimeout(() => { if (S.kid===k && !k.next) prepNext(k); }, 4000); }
  const paperDefault = k.pencilFirst;
  RT = {mode: it.type==="paper" ? "paper" : (paperDefault && ["fix","dictation","open"].includes(it.type) ? "paper" : "type"),
        tried:[], marks: it.words ? it.words.map(()=>null) : [], checks:[]};
  RT.stage = it.lesson && (k.lessonMode !== "off" || lessonFirst(k, it.skill)) && !k.current?.checkpoint ? "lesson" : "task";
  if (it.type==="proj"){ const pj = ensureProject(k); RT.projStep = pj.step; RT.stage = "task"; it.title = `Writing project: ${PROJ_STEPS[pj.step]}`; }
  RT.t0 = Date.now();
  if (it._draft){ if (it.type==="org") RT.org = Object.assign({}, it._draft); else if (it._draft.typed!=null){ RT.typed = it._draft.typed; RT.mode = "type"; } }
}
async function beginSession(){
  const k = S.kid; S.msg = ""; S.combo = 0; S.sessBadges = [];
  if (k.next && (k.next.made||0) < LESSON_RELEASE) k.next = null;
  const bonus = k.lastDay===dayKey();
  if (k.next?.items?.length && !k.next.checkpoint) k.next.items = k.next.items.filter(it => it.type!=="proj" || projEligible(k, dayKey()));
  if (k.next?.items?.length){ k.current = {items:k.next.items, idx:0, results:[], checkpoint:k.next.checkpoint||null, bonus}; k.next = null; await saveKid(k); startRT(k.current.items[0]); S.view="task"; render(); return; }
  S.gen = {made:0,total:k.perSession||6}; S.view = "gen"; render();
  try{
    const {items} = await generateSession(k, (m,t)=>{ S.gen={made:m,total:t}; const el = document.getElementById("gencount"); if (S.view==="gen" && el) el.textContent = `${m} of ${t} tasks ready`; });
    k.current = {items, idx:0, results:[], bonus}; await saveKid(k);
    startRT(items[0]); S.view = "task"; render();
  }catch(e){
    if (e?.code==="not_granted" || e?.code==="sampling_disabled"){ S.sample = null; return beginSession(); }
    S.msg = e?.code==="no_starter" ? "You've done every task in the starter set! A grown-up can check that Daily Quest is set up, then new quests will come back." : ["rate_limited","daily_limit","network","logged_out"].includes(e?.code) ? sampleErrText(e) : "Daily Quest couldn't build your quest just now. Wait a minute, then tap start to try again.";
    S.view = "kid"; render();
  }
}
async function prepNext(k){
  if (!S.sample || k.next || S.prepping) return;
  S.prepping = true;
  try{ const {items} = await generateSession(k, null, tomorrowKey()); k.next = {items, made:Date.now()}; await saveKid(k); }catch(e){}
  S.prepping = false; if (S.view==="done") render();
}
async function finishTask(score, response, feedback){
  const k = S.kid, c = k.current, it = c.items[c.idx];
  delete it._draft; clearTimeout(RT.draftT);
  RT.finished = true; RT.score = score; RT.cheer = pickOne(CHEERS);
  const before = k.skills[it.skill]?.level || 1;
  const d = c.checkpoint || it.type==="proj" ? 0 : applyResult(k, it.skill, score);
  const minutes = clamp(Math.round((Date.now() - (RT.t0||Date.now()))/30000)/2, 0.5, 30);
  portfolioRecord(k, it, score, response, minutes, c.checkpoint, {photo:RT.photo, feedback:RT.feedback, typed:RT.typed, note:RT.note, published:!!RT.projPublished}).catch(()=>{});
  S.combo = score >= 0.85 ? (S.combo||0)+1 : 0;
  const tough = !c.checkpoint && isWeak(k, it.skill), got = starsFor(score) * (tough ? 2 : 1);
  c.results.push({skill:it.skill, score, d, to:k.skills[it.skill]?.level, stars:got, ...(RT.feedback?.points ? {points: RT.feedback.points} : {})});
  k.stars += got;
  RT.thoughtful = !!(RT.feedback && RT.feedback.thoughtful && !RT.feedback.silly && score >= 0.6 && !c.checkpoint);
  if (RT.thoughtful){ k.stars += 1; c.results[c.results.length-1].stars += 1; bump(k,"thoughtful"); }
  if (!c.checkpoint){
    if (score >= 0.99 && ["open","org"].includes(it.type)) bump(k,"perfect");
    if (tough && score >= 0.85) bump(k,"tough");
    if (needsProof(it) && score >= 0.6) bump(k,"proof");
    if (it.skill==="write.santa" && score >= 0.6) bump(k,"santa");
    if (RT.redoUsed && score >= 0.6) bump(k,"redo");
  }
  const today = dayKey(); k.daylog = k.daylog || {};
  const dl = k.daylog[today] || (k.daylog[today] = {done:0, goal:c.items.length, min:0});
  if (!c.bonus) dl.done = Math.min(dl.goal, dl.done + 1);
  dl.min = Math.round((dl.min + minutes)*10)/10;
  for (const key of Object.keys(k.daylog)) if (daysBetween(key, today) > 70) delete k.daylog[key];
  if (it._rev) k.review = (k.review||[]).filter(r => r.skill !== it.skill);
  if (score < 0.6 && !c.checkpoint && it.type!=="paper")
    k.review = (k.review||[]).filter(r => r.skill !== it.skill).concat([{skill:it.skill, due: dayKey(new Date(Date.now()+2*864e5)), title: it.title||"", what: String(it.question||it.prompt||it.instructions||it.sentence||it.pattern||it.title||"").slice(0,240)}]).slice(-8);
  const ans = {mode:RT.mode, tried:RT.tried||[], typed:RT.typed??null, marks:RT.marks||[], note:RT.note||"", feedback:RT.feedback||null, partA:RT.partA, bTried:RT.bTried||null};
  if (it._starter) k.starterSeen = [...new Set([...(k.starterSeen||[]), it.title])].slice(-60);
  k.recent = [{id:Date.now(), day:dayKey(), skill:it.skill, type:it.type, title:it.title||"", topic: String(it.passage||it.prompt||it.question||it.sentence||"").replace(/[#*\[\]{}]/g,"").replace(/\s+/g," ").slice(0,90), score:Math.round(score*100)/100, min:minutes, tough,
    response: String(response||"").slice(0,3000), feedback: String(feedback||"").slice(0,1500),
    item: JSON.parse(JSON.stringify(it)), ans: JSON.parse(JSON.stringify(ans))}, ...(k.recent||[])].slice(0,30);
  const sk = k.skills[it.skill];
  if (sk && score >= 0.85 && sk.reteach){ delete sk.reteach; delete sk.lastMiss; }
  if (score < 0.6 && it.type!=="paper" && !c.checkpoint && !SKILLS[it.skill]?.season){
    RT.needReteach = true; if (sk) sk.reteach = true;
    if (S.sample){ const myRT = RT; genReteach(k, it, response).then(r => { myRT.rt = r; if (sk && r.whatHappened) sk.lastMiss = String(r.whatHappened).slice(0,240); if (RT===myRT && RT.stage==="reteach") render(); })
      .catch(e => { myRT.rtErr = true; if (RT===myRT && RT.stage==="reteach") render(); }); }
    else RT.rtErr = true;
  }
  { const a0 = k.skills[it.skill]?.level || 1; if (!c.checkpoint && Math.floor(a0) > Math.floor(before)) bump(k,"levels"); }
  RT.newBadges = checkBadges(k); S.sessBadges = (S.sessBadges||[]).concat(RT.newBadges.map(b=>b.id));
  render();
  RT.newBadges.forEach((b,i) => setTimeout(()=>{ FX.level(); FX.toast("New badge: "+b.name, "level"); }, 2600 + i*1800));
  const after = k.skills[it.skill]?.level || 1;
  if (score >= 0.85){ FX.win(true); FX.toast(S.combo>=3 ? `${S.combo} in a row!` : RT.cheer, S.combo>=3 ? "combo" : "good"); }
  else if (score >= 0.6){ FX.win(false); FX.toast(pickOne(NICE), "good"); }
  else FX.oops();
  if (Math.floor(after) > Math.floor(before)) setTimeout(()=>{ FX.level(); FX.toast(`Level up! ${SKILLS[it.skill].name} ${lvlLabel(after)}`, "level"); }, 1900);
  await saveKid(k);
}
async function nextTask(){
  const k = S.kid, c = k.current;
  c.idx += 1;
  if (c.idx >= c.items.length){
    const today = dayKey();
    if (k.lastDay !== today){ k.streak = (k.lastDay && daysBetween(k.lastDay, today)===1) ? k.streak+1 : 1; k.lastDay = today; }
    k.wlDays = [...new Set([...(k.wlDays||[]), today])].sort().slice(-60); // a Daily Quest day, for stars that fade
    S.sessBadges = (S.sessBadges||[]).concat(checkBadges(k).map(b=>b.id));
    const merged = {};
    for (const r of c.results){ merged[r.skill] = merged[r.skill] ? {...r, d: merged[r.skill].d + r.d} : {...r}; }
    S.lastSession = {stars: c.results.reduce((a,r)=>a+(r.stars ?? starsFor(r.score)),0), ups: c.checkpoint ? [] : Object.values(merged)};
    if (c.checkpoint){ try{ await saveCheckpointResult(k, c); }catch(e){} }
    k.current = null; await saveKid(k);
    S.doneShown = false; S.view = "done"; render(); S.doneShown = true; FX.yay();
    const target = S.lastSession.stars, el = document.getElementById("starcount"); let n = 0;
    const iv = setInterval(()=>{ n++; if (el) el.textContent = "+"+n; FX.tick(); if (n>=target) clearInterval(iv); }, 120);
    prepNext(k); return;
  }
  await saveKid(k);
  startRT(c.items[c.idx]); render();
}

// ====== First-time setup: one question per screen, then the two-button landing ======
const OB_STEPS = ["Welcome","Grown-up PIN","Add your child","All set"];
function obHead(i){ return `<div class="obsteps">${OB_STEPS.map((t,j)=>`<span class="obstep ${j<i?"done":j===i?"on":""}"><b>${j<i?"✓":j+1}</b><span>${t}</span></span>`).join("")}</div>`; }
const INTEREST_IDEAS = ["animals","space","horses","baking","soccer","dinosaurs","art and drawing","ocean life","building and LEGO","gardening","music","bugs"];
function viewOnboard(){
  setKidTheme(null);
  const ob = S.ob || (S.ob = {step:0, added:[]}), st = ob.step, err = S.formErr ? `<p class="warnline">${esc(S.formErr)}</p>` : "";
  let body = "";
  if (st===0) body = `<div class="card stack obcard">
      <span class="obicon">👋</span><h1>Welcome to Daily Quest!</h1>
      <p>Each day your child gets a short quest of reading, writing, spelling and grammar tasks that match their level and interests, and you get a grown-up dashboard to see how it's going. Setup takes about two minutes.</p>
      <h3>First, a quick note about privacy</h3>
      <div class="stack notice obnotice">${MMWL.notice}</div>
      <label class="check"><input type="checkbox" id="c-agree" ${ob.agree?"checked":""}><span><b>I am this child's parent or guardian, and I agree</b> to Daily Quest keeping and using my child's work as described above.</span></label>
      ${err}<div class="obnav"><span></span><button class="btn" data-act="ob-next0">Next</button></div></div>`;
  if (st===1) body = `<div class="card stack obcard">
      <span class="obicon">🔒</span><h1>Make a grown-up PIN</h1>
      <p>The PIN keeps kids out of the grown-up dashboard, where you add children, change settings and read their work. Pick 4 to 8 numbers you'll remember.</p>
      <div class="grid2">
        <div class="field"><label for="c-pin">PIN</label><input type="password" id="c-pin" inputmode="numeric" autocomplete="new-password" maxlength="8"></div>
        <div class="field"><label for="c-pin2">Type it again</label><input type="password" id="c-pin2" inputmode="numeric" autocomplete="new-password" maxlength="8"></div>
      </div>
      ${err}<div class="obnav"><button class="btn ghost" data-act="ob-back">Back</button><button class="btn" data-act="ob-next1">Next</button></div></div>`;
  if (st===2){ const tmp = {holidays: ob.holidays||[]}; body = `<div class="card stack obcard">
      <span class="obicon">🧒</span><h1>${ob.added.length ? "Add another child" : "Add your child"}</h1>
      <p class="muted">Daily Quest gives each child a fun made-up game name, so no real names are stored.</p>
      <div class="grid2">
        <div class="field"><label for="o-grade">Grade</label><select id="o-grade">${[1,2,3,4,5,6,7,8].map(n=>`<option value="${n}" ${n===(ob.grade||3)?"selected":""}>Grade ${n}</option>`).join("")}</select></div>
        <div class="field"><label for="o-age">Age</label><input type="text" id="o-age" inputmode="numeric" value="${esc(ob.age||"")}" placeholder="For example: 8"></div>
      </div>
      <div class="field"><label for="o-int">What do they love? Reading passages are themed around these.</label><input type="text" id="o-int" value="${esc(ob.interests||"")}" placeholder="Type a few, or tap the ideas below">
        <div class="idearow">${INTEREST_IDEAS.map(t=>`<button class="ideachip" data-act="ob-idea" data-v="${esc(t)}">+ ${esc(t)}</button>`).join("")}</div></div>
      <div class="field"><label>Holidays your family celebrates (optional)</label>${holidayChecks(tmp, "o")}<span class="muted small">Tasks are themed around these in the two weeks before each one. Holidays you don't check never come up.</span></div>
      ${err}<div class="obnav">${ob.added.length ? `<button class="btn ghost" data-act="ob-skip">Skip</button>` : `<span></span>`}<button class="btn" data-act="ob-add" ${S.busyAdd?"disabled":""}>${S.busyAdd?"Adding...":"Add child"}</button></div></div>`; }
  if (st===3){ const max = MMWL.maxKids||4, n = (MMWL.children||[]).length; body = `<div class="card stack obcard">
      <span class="obicon">🎉</span><h1>You're all set!</h1>
      <div class="stack">${(MMWL.children||[]).map(c=>`<div class="obkid" data-kid="${c.color}"><b>${esc(c.username)}</b><span class="muted small">Grade ${c.grade}</span></div>`).join("")}</div>
      <p class="muted small">You can change any of this later in the grown-up dashboard under Settings and skills, including mini lessons, writing supports and which skills to focus on.</p>
      <div class="obnav">${n < max ? `<button class="btn ghost" data-act="ob-more">Add another child</button>` : `<span></span>`}<button class="btn" data-act="ob-done">I'm done</button></div></div>`; }
  return `${topbar("")}<div class="stack obwrap">${obHead(st)}${body}</div>`;
}
function viewLanding(){
  setKidTheme(null);
  return `${topbar("")}<div class="stack obwrap">
    <h1 style="text-align:center">Where would you like to go?</h1>
    <div class="landgrid">
      <button class="landpill kids" data-act="home"><span class="landicon">🐉</span><b>Kids' dashboard</b><span>Pick a kid and start today's quest</span></button>
      <button class="landpill grown" data-act="parent"><span class="landicon">📋</span><b>Grown-up dashboard</b><span>Reports, settings, checkpoints and portfolio</span></button>
    </div></div>`;
}

// ====== Grown-up gate, privacy agreement and family setup (website version) ======
function viewConsent(){
  setKidTheme(null);
  return `${topbar("")}
  <div class="stack">
    <h1>Welcome, grown-up!</h1>
    <div class="card stack">
      <h3>Before your child starts, please read this</h3>
      <div class="stack notice">${MMWL.notice}</div>
      <label class="check"><input type="checkbox" id="c-agree"><span><b>I am this child's parent or guardian, and I agree</b> to Daily Quest keeping and using my child's work as described above.</span></label>
      <div class="grid2">
        <div class="field"><label for="c-pin">Make a grown-up PIN (4 to 8 numbers)</label><input type="password" id="c-pin" inputmode="numeric" autocomplete="new-password" maxlength="8"></div>
        <div class="field"><label for="c-pin2">Type the PIN again</label><input type="password" id="c-pin2" inputmode="numeric" autocomplete="new-password" maxlength="8"></div>
      </div>
      <p class="muted small">The PIN keeps kids out of the grown-up dashboard, where you add children, change settings and read their work.</p>
      ${S.formErr ? `<p class="warnline">${esc(S.formErr)}</p>` : ""}
      <div><button class="btn" data-act="consent">Agree and continue</button></div>
    </div>
  </div>`;
}
function viewPin(){
  setKidTheme(null);
  return `${topbar(kidIds().length ? `<button class="link" data-act="home">Back to kids</button>` : "")}
  <div class="stack" style="max-width:460px; margin:0 auto">
    <h1>Grown-ups only</h1>
    <div class="card stack">
      <div class="field"><label for="g-pin">Enter your grown-up PIN</label><input type="password" id="g-pin" inputmode="numeric" autocomplete="current-password" maxlength="8"></div>
      ${S.formErr ? `<p class="warnline">${esc(S.formErr)}</p>` : ""}
      <div><button class="btn" data-act="pinok">Open the dashboard</button></div>
      <p class="muted small">Forgot it? Email us from the address on your account and we will reset it.</p>
    </div>
  </div>`;
}
function familyHTML(){
  const kids = MMWL.children||[];
  const rows = kids.map(c => `<div class="spread famrow" data-kid="${c.color}"><div><b>${esc(c.username)}</b> <span class="muted small">Grade ${c.grade}</span></div>
    ${S.delAsk===c.id
      ? `<div class="row"><span class="small"><b>Delete ${esc(c.username)} and all of their work?</b> This cannot be undone.</span><button class="btn danger" data-act="kiddel" data-id="${c.id}">Yes, delete</button><button class="btn ghost" data-act="kiddelno">Keep</button></div>`
      : `<button class="link" data-act="kiddelask" data-id="${c.id}">Delete child and data</button>`}</div>`).join("");
  return `<div class="card stack">
      <h3>Your children</h3>
      ${rows || `<p class="muted">No children yet. Add your first one below.</p>`}
    </div>
    ${kids.length < (MMWL.maxKids||4) ? `<div class="card stack">
      <h3>Add a child</h3>
      <p class="muted small">Your child gets a fun game name made up by Daily Quest, so no real names are stored. Every skill starts at the grade you pick and adjusts as they work.</p>
      <div class="row"><div class="field"><label for="f-grade">Grade</label><select id="f-grade">${[1,2,3,4,5,6,7,8].map(n=>`<option value="${n}" ${n===3?"selected":""}>Grade ${n}</option>`).join("")}</select></div>
      <div style="align-self:flex-end"><button class="btn" data-act="kidadd" ${S.busyAdd?"disabled":""}>${S.busyAdd?"Adding":"Add child"}</button></div></div>
    </div>` : ""}
    ${S.formErr ? `<p class="warnline">${esc(S.formErr)}</p>` : ""}
    <details class="card"><summary><b>Privacy: what Daily Quest keeps</b></summary><div class="stack notice" style="margin-top:12px">${MMWL.notice}</div></details>`;
}
async function openParent(){
  if (!S.parentOK){ S.formErr = ""; S.view = "pin"; render(); setTimeout(()=>$("#g-pin")?.focus(), 50); return; }
  if (!S.parentTab || (S.parentTab!=="family" && !S.kids[S.parentTab])) S.parentTab = kidIds()[0] || "family";
  S.view = "parent"; render();
}
async function familyAct(act, el){
  if (act && act.startsWith("ob-")){
    const ob = S.ob || (S.ob = {step:0, added:[]}); S.formErr = "";
    const keep = () => { if ($("#o-grade")){ ob.grade = +$("#o-grade").value; ob.age = $("#o-age").value.trim(); ob.interests = $("#o-int").value.trim(); ob.holidays = HOLIDAYS.map(h=>h[0]).filter(h => $("#o-hol-"+h)?.checked); } };
    if (act==="ob-next0"){ ob.agree = $("#c-agree").checked; if (!ob.agree){ S.formErr = "Please check the box to agree."; render(); return true; } ob.step = 1; render(); setTimeout(()=>$("#c-pin")?.focus(), 50); return true; }
    if (act==="ob-back"){ ob.step = Math.max(0, ob.step-1); render(); return true; }
    if (act==="ob-next1"){
      const pin = $("#c-pin").value.trim(), pin2 = $("#c-pin2").value.trim();
      if (!/^\d{4,8}$/.test(pin)){ S.formErr = "Choose a PIN of 4 to 8 numbers."; render(); return true; }
      if (pin !== pin2){ S.formErr = "The two PINs don't match."; render(); return true; }
      el.disabled = true;
      try{ await API.req("POST", "/consent", {agree:true, pin}); MMWL.consent = true; MMWL.hasPin = true; S.pin = pin; S.parentOK = true; ob.step = (MMWL.children||[]).length ? 3 : 2; }
      catch(e){ S.formErr = e.message || "That didn't save. Try again."; }
      render(); return true;
    }
    if (act==="ob-idea"){ const t = $("#o-int"); const cur = t.value.split(",").map(x=>x.trim()).filter(Boolean); if (!cur.includes(el.dataset.v)) cur.push(el.dataset.v); t.value = cur.join(", "); el.classList.add("on"); return true; }
    if (act==="ob-add"){
      keep(); S.busyAdd = true; render();
      try{
        const r = await API.req("POST", "/children", {grade: ob.grade||3, pin: S.pin});
        MMWL.children = r.children;
        if (r.child){ await loadKid(r.child.id); const kk = S.kids[r.child.id];
          if (kk){ const a = parseInt(ob.age); if (a) kk.age = clamp(a, 4, 18); kk.interests = ob.interests || kk.interests; kk.holidays = ob.holidays||[]; kk.xmas = kk.holidays.includes("christmas"); kk.lessonMode = "always"; await saveKid(kk); } }
        ob.added.push(r.child?.id); ob.grade = 3; ob.age = ""; ob.interests = ""; ob.holidays = []; ob.step = 3;
      }catch(e){ S.formErr = e.message || "That didn't work. Try again."; }
      S.busyAdd = false; render(); return true;
    }
    if (act==="ob-more"){ ob.step = 2; render(); return true; }
    if (act==="ob-skip"){ ob.step = 3; render(); return true; }
    if (act==="ob-done"){ S.ob = null; S.parentTab = kidIds()[0] || "family"; S.view = "landing"; render(); return true; }
  }
  if (act==="consent"){
    const agree = $("#c-agree").checked, pin = $("#c-pin").value.trim(), pin2 = $("#c-pin2").value.trim();
    if (!agree){ S.formErr = "Please check the box to agree."; render(); return true; }
    if (!/^\d{4,8}$/.test(pin)){ S.formErr = "Choose a PIN of 4 to 8 numbers."; render(); return true; }
    if (pin !== pin2){ S.formErr = "The two PINs don't match."; render(); return true; }
    el.disabled = true;
    try{ await API.req("POST", "/consent", {agree:true, pin}); MMWL.consent = true; MMWL.hasPin = true; S.pin = pin; S.parentOK = true; S.formErr = ""; S.parentTab = "family"; S.view = "parent"; }
    catch(e){ S.formErr = e.message || "That didn't save. Try again."; }
    render(); return true;
  }
  if (act==="pinok"){
    const pin = $("#g-pin").value.trim(); el.disabled = true;
    try{ await API.req("POST", "/pin", {pin}); S.pin = pin; S.parentOK = true; S.formErr = "";
      if (S.afterPin==="onboard"){ S.afterPin = null; S.ob = {step:2, added:[]}; S.view = "onboard"; render(); } else await openParent(); }
    catch(e){ S.formErr = e.code==="mmwl_pin" ? "That PIN isn't right. Try again." : (e.message||"Try again."); render(); }
    return true;
  }
  if (act==="kidadd"){
    const grade = +$("#f-grade")?.value || 3;
    S.busyAdd = true; S.formErr = ""; render();
    try{
      const r = await API.req("POST", "/children", {grade, pin: S.pin});
      MMWL.children = r.children; S.busyAdd = false;
      if (r.child){ await loadKid(r.child.id); S.parentTab = r.child.id; S.ptab2 = "settings"; }
    }catch(e){ S.busyAdd = false; S.formErr = e.message || "That didn't work. Try again."; }
    render(); return true;
  }
  if (act==="kiddelask"){ S.delAsk = el.dataset.id; render(); return true; }
  if (act==="kiddelno"){ S.delAsk = null; render(); return true; }
  if (act==="kiddel"){
    el.disabled = true;
    try{ const r = await API.req("DELETE", "/children/"+el.dataset.id+"?pin="+encodeURIComponent(S.pin||"")); MMWL.children = r.children; delete S.kids[el.dataset.id]; S.delAsk = null; if (S.parentTab===el.dataset.id) S.parentTab = "family"; FX.toast("Deleted", "good"); }
    catch(e){ S.formErr = e.message || "That didn't delete. Try again."; }
    render(); return true;
  }
  return false;
}

// ====== Real pictures for [photo] and [picture] markers (Wikipedia, through the website) ======
const PHOTO_CACHE = {}, PHOTO_READY = {};
function photoFor(q){
  if (!PHOTO_CACHE[q]) PHOTO_CACHE[q] = API.req("GET", "/photo?q="+encodeURIComponent(q)).then(r => (PHOTO_READY[q] = r || {src:""})).catch(() => (PHOTO_READY[q] = {src:""}));
  return PHOTO_CACHE[q];
}
function putPhoto(f, r){
  if (!r || !r.src || !f.isConnected || f.querySelector(".pphoto")) return;
  const fr = f.querySelector(".pframe"); if (!fr) return;
  const box = document.createElement("div"); box.className = "pphoto";
  const img = new Image(); img.alt = f.dataset.photo; img.decoding = "async"; img.src = r.src;
  img.onerror = () => { if (box.isConnected) box.replaceWith(fr); };
  const cr = document.createElement("a"); cr.className = "pcredit"; cr.href = r.link || "https://www.wikipedia.org"; cr.target = "_blank"; cr.rel = "noopener"; cr.textContent = "Picture: "+(r.credit||"Wikipedia");
  box.append(img, cr); fr.replaceWith(box);
}
function hydratePhotos(root){
  if (!S.photos) return;
  (root||document).querySelectorAll("figure.pfig[data-photo]:not([data-done])").forEach(f => {
    f.dataset.done = "1";
    const q = f.dataset.photo;
    if (PHOTO_READY[q]) putPhoto(f, PHOTO_READY[q]);
    else photoFor(q).then(r => putPhoto(f, r));
  });
}
new MutationObserver(() => hydratePhotos(document.getElementById("app"))).observe(document.getElementById("app"), {childList:true, subtree:true});

// ====== Events ======
document.addEventListener("click", async (ev) => {
  const el = ev.target.closest("[data-act]"); if (!el) return;
  const act = el.dataset.act;
  if (el.classList.contains("choice") || /next|done|send|check|submit|fix|pick|close|home|kid/i.test(act) && !/^(read|say|speak)/i.test(act)) hush();
  const k = S.kid, it = k?.current?.items?.[k.current.idx];
  if (["kidhome","home","parent","past","shop","shopfrom","review","preview"].includes(act)) flushDraft();
  if (act==="tick"){ RT.checks[+el.dataset.i] = el.checked; const b = document.querySelector('[data-act="paperdone"],[data-act="openself"]'); if (b && !RT.photo) b.disabled = !RT.checks.some(Boolean); return; }
  if (act==="ptog") return; // handled on change
  if (await familyAct(act, el)) return;
  if (act==="pick"){ el.disabled = true; S.msg = ""; S.kid = await loadKid(el.dataset.id); S.view = "kid"; render(); return; }
  if (act==="gram" || act==="gramvisit"){ const sibs = kidIds().filter(x => x!==k?.id); const oid = act==="gramvisit" && el.dataset.id ? el.dataset.id : sibs[0];
    if (oid && (act==="gram" || !S.sis || S.sis.id!==oid)){ S.sis = null; try{ S.sis = await loadKid(oid); }catch(e){} }
    if (!oid) S.sis = null;
    S.gramOf = act==="gramvisit" && S.sis ? oid : null; S.view = "gram"; render(); return; }
  if (act==="sisterlike"){ const oid = S.gramOf; if (oid){ k.likesGiven = k.likesGiven || {}; const arr = k.likesGiven[oid] = k.likesGiven[oid] || []; const id = +el.dataset.id, i = arr.indexOf(id); if (i>=0) arr.splice(i,1); else { arr.push(id); FX.tick(); } k.likesGiven[oid] = arr.slice(-80); saveKid(k); render(); } return; }
  if (act==="bestpage"){ S.view = "best"; render(); return; }
  if (act==="gramlike"){ const po = (k.album||[]).find(x=>String(x.id)===el.dataset.id); if (po){ po.liked = !po.liked; if (po.liked) FX.tick(); saveKid(k); render(); } return; }
  if (act==="bestpick"){ const r = (k.recent||[]).find(x=>String(x.id)===el.dataset.id); if (r){ k.best = k.best || {}; k.best[weekKey()] = {rid:r.id, title:r.title||SKILLS[r.skill]?.name||"Writing", skill:r.skill, day:r.day, response:String(r.response||"").slice(0,3000), score:r.score, reply:"", replyDay:""}; bump(k,"best"); const nb = checkBadges(k); S.view = "kid"; render(); FX.win(true); FX.toast("Best Work picked!", "good"); nb.forEach((b,i)=>setTimeout(()=>{ FX.level(); FX.toast("New badge: "+b.name, "level"); }, 1500+i*1800)); await saveKid(k); } return; }
  if (act==="bwreply"){ const kk = S.kids[S.parentTab], w = kk.best?.[el.dataset.wk]; if (w){ w.reply = ($("#bw-"+el.dataset.wk)?.value||"").trim().slice(0,600); w.replyDay = dayKey(); await saveKid(kk); render(); } return; }
  if (act==="home"){ S.view = "home"; render(); return; }
  if (act==="kidhome"){ S.view = "kid"; render(); return; }
  if (act==="cookie"){ const kk = S.kid; if (kk && kk.cookieDay!==dayKey()){ kk.cookieDay = dayKey(); kk.stars = (kk.stars||0) + 1; FX.win(true); FX.toast("Bonus star from Cookie!", "good"); bump(kk,"cookie"); checkBadges(kk).forEach((b,i)=>setTimeout(()=>{ FX.level(); FX.toast("New badge: "+b.name, "level"); }, 1500+i*1800)); saveKid(kk); } render(); return; }
  if (act==="past"){ if (S.view!=="review") S.reviewBack = S.view==="parent" ? "parent" : S.view==="done" ? "done" : "kid"; S.view = "past"; render(); return; }
  if (act==="shopfrom"){ el.disabled = true; S.kid = await loadKid(el.dataset.id); S.tryOn = null; S.view = "dragon"; render(); return; }
  if (act==="shop"){ S.tryOn = null; S.view = "dragon"; render(); return; }
  if (act==="shopcat"){ S.shopCat = el.dataset.c; S.tryOn = null; render(); return; }
  if (act==="tryon"){ const c = el.dataset.c, v = el.dataset.v; S.tryOn = k.look[c]===v ? null : {[c]:v}; render(); FX.tick(); return; }
  if (act==="tryclear"){ S.tryOn = null; render(); return; }
  if (act==="wear" && S.tryOn){ Object.assign(k.look, S.tryOn); S.tryOn = null; render(); FX.win(false); saveKid(k); return; }
  if (act==="buy" && S.tryOn){
    const [c,v] = Object.entries(S.tryOn)[0], item = SHOP.find(s=>s.cat===c).items.find(i=>i[0]===v);
    if (starsLeft(k) < item[2] || shopLocked(k)) return;
    k.spent = (k.spent||0) + item[2]; k.owned.push(c+":"+v); k.look[c] = v; S.tryOn = null;
    render(); FX.win(true); FX.toast(`You got ${item[1]}!`, "level"); saveKid(k); return;
  }
  if (act==="results"){ S.view = "done"; render(); return; }
  if (act==="review"){ S.reviewIdx = +el.dataset.i; S.view = "review"; render(); return; }
  if (act==="preview"){ S.kid = S.kids[S.parentTab]; S.reviewBack = "parent"; S.reviewIdx = +el.dataset.i; S.view = "review"; render(); return; }
  if (act==="parent"){ await openParent(); return; }
  if (act==="start"){ beginSession(); return; }
  if (act==="resume"){ startRT(k.current.items[k.current.idx]); S.view = "task"; render(); return; }
  if (act==="next"){ nextTask(); return; }
  if (act==="doupdate"){ el.disabled = true; try{ flushDraft(); }catch(e){} try{ if (S.kid) await saveKid(S.kid); }catch(e){}
    try{ sessionStorage.setItem("mmwl_back", JSON.stringify({kid:S.kid?.id||"", view:S.view, parent:S.parentTab||"", ptab2:S.ptab2||""})); }catch(e){}
    location.reload(); return; }
  if (act==="seennotes"){ try{ localStorage.setItem("mmwl_seen_notes", String(window.MMWL?.announce?.id||0)); }catch(e){} render(); return; }
  if (act==="ptopic"){ RT.pTopic = el.value; const own = $("#ptopicown"); if (own) own.value = ""; document.querySelectorAll(".topicopt").forEach(o => o.classList.toggle("on", o.querySelector("input")===el)); projUpdate(); return; }
  if (act==="projdone"){ if (RT.busy) return; RT.busy = true; try{ await projDone(k, it); } finally { RT.busy = false; } return; }
  if (act==="mode"){ saveTyped(it); RT.mode = el.dataset.v; render(); return; }
  if (act==="say"){ const w = it.words[+el.dataset.i]; say(`${w.word}. ${w.sentence||""} ${w.word}.`); return; }
  if (act==="sayw"){ const w = it.words[+el.dataset.i]; const ws = dictWords(w.word); say(ws[+el.dataset.j]||"", .75); return; }
  if (act==="sayslow"){ const w = it.words[+el.dataset.i]; say(w.word, .6); return; }
  if (act==="peek"){ RT.peek = RT.peek===+el.dataset.i ? null : +el.dataset.i; saveTyped(it); render(); return; }
  if (act==="reteach"){ RT.stage = "reteach"; RT.rpIdx = 0; RT.rpTried = []; RT.rpOk = false; RT.rpFirst = 0; render(); return; }
  if (act==="rpick"){ const p = RT.rt.practice[RT.rpIdx||0], j = +el.dataset.i;
    if (j===p.answer){ RT.rpOk = true; if (!(RT.rpTried||[]).length) RT.rpFirst = (RT.rpFirst||0)+1; FX.win(false); }
    else { RT.rpTried = [...(RT.rpTried||[]), j]; FX.oops(); }
    render(); return; }
  if (act==="rpnext"){ RT.rpIdx = (RT.rpIdx||0)+1; RT.rpTried = []; RT.rpOk = false; render(); return; }
  if (act==="sayrt"){ const R = RT.rt; say([R.title, R.whatHappened, R.rule, ...(R.steps||[]), ...(R.examples||[]).map(e=>String(e.text).replace(/[{}]/g,""))].filter(Boolean).join(". ")); return; }
  if (act==="rtdone"){ RT.rtDone = true; RT.stage = "task";
    const s = k.skills[it.skill], n = RT.rt?.practice?.length || 0;
    if (s && n){ const frac = (RT.rpFirst||0)/n; s.acc = Math.round((0.85*s.acc + 0.15*frac)*100)/100; }
    if (k.recent?.[0]) k.recent[0].reteach = {title: RT.rt?.title || "", firstTry: RT.rpFirst||0, of: n};
    render(); FX.toast("Nice work learning it!", "good"); saveKid(k); return; }
  if (act==="lessondone"){ RT.stage = "task"; render(); return; }
  if (act==="lessonagain"){ saveTyped(it); RT.stage = "lesson"; render(); return; }
  if (act==="lcheck"){ RT.lpick = +el.dataset.i; render(); if (RT.lpick===it.lesson.check.answer){ FX.win(false); } else FX.oops(); return; }
  if (act==="saylesson"){ const L = it.lesson; say([L.title, L.rule, ...(L.examples||[]).map(e=>e.text.replace(/[{}]/g,"")+". "+(e.note||""))].join(". ")); return; }
  if (act==="hint"){ RT.hint = true; render(); return; }
  if (act==="choose"){
    const i = +el.dataset.i, hasB = !!it.evidence && !k.current?.checkpoint;
    if (RT.aDone || RT.finished) return;
    if (i===it.answer){ const score = RT.tried.length ? (RT.tried.length===1?0.55:0.3) : (RT.hint?0.7:1);
      if (hasB){ RT.partA = score; RT.aDone = true; RT.bTried = []; render(); FX.win(false); return; }
      finishTask(score, it.choices[i]); }
    else { RT.tried.push(i); RT.hint = true; if (k.current?.checkpoint || RT.tried.length >= Math.min(2, it.choices.length-1)){ if (hasB){ RT.partA = 0; RT.aDone = true; RT.bTried = []; render(); FX.oops(); return; } finishTask(0, "Missed: "+it.choices[i]); } else { render(); FX.oops(); document.querySelector(`[data-act="choose"][data-i="${i}"]`)?.classList.add("shake"); } }
    return;
  }
  if (act==="chooseb"){
    const i = +el.dataset.i, ev = it.evidence; if (!ev || RT.finished) return;
    const sum = b => Math.round((0.6*(RT.partA||0) + 0.4*b)*100)/100;
    if (i===ev.answer) finishTask(sum(RT.bTried.length ? 0.4 : 1), `Part A: ${it.choices[it.answer]}\nPart B: ${ev.choices[i]}`);
    else { RT.bTried.push(i); if (RT.bTried.length >= 2) finishTask(sum(0), `Part A: ${it.choices[it.answer]}\nPart B missed: ${ev.choices[i]}`); else { render(); FX.oops(); } }
    return;
  }
  if (act==="fixreset"){ RT.typed = it.sentence; RT.fixStarted = false; RT.fixMsg = false; render(); return; }
  if (act==="fixreveal"){ RT.reveal = true; render(); return; }
  if (act==="fixself"){ finishTask(+el.dataset.v, "(on paper) self-checked"); return; }
  if (act==="fixcheck"){
    const v = $("#fixin").value; RT.typed = v;
    if (norm(v)===norm(it.sentence)){ RT.fixMsg = true; render(); return; }
    RT.fixMsg = false;
    if (norm(v)===norm(it.answer)){ RT.note = ""; finishTask(1, v); return; }
    const local = localFixScore(it, v);
    if (!S.sample){ RT.note = "Compare yours with the fixed sentence."; RT.fixed = local; finishTask(local.score, v); return; }
    RT.busy = true; render();
    try{ const r = await checkFix(k, it, v); RT.busy=false;
      const errs = Math.max(1, Number(r?.errors)||local.total), fixed = clamp(Number(r?.fixed)||0, 0, errs);
      RT.fixed = {fixed, total:errs, missed: Array.isArray(r?.missed) ? r.missed.slice(0,6) : []};
      RT.note = r?.note||""; finishTask(fixed>=errs ? 1 : Math.round(fixed/errs*100)/100, v, [r?.note, ...(RT.fixed.missed||[]).map(m=>"Missed: "+m)].filter(Boolean).join("\n")); }
    catch(e){ RT.busy=false; RT.note = ""; RT.fixed = local; finishTask(local.score, v); }
    return;
  }
  if (act==="undl"){ RT.under = RT.under || {}; RT.under[+el.dataset.i] = !RT.under[+el.dataset.i]; el.classList.toggle("on", !!RT.under[+el.dataset.i]); if (RT.under[+el.dataset.i]) FX.tick(); return; }
  if (act==="dictcheck"){
    if (RT.mode==="type"){ RT.typed = it.words.map((_,i)=>$("#dw"+i)?.value||""); RT.reveal = true;
      const right = it.words.filter((w,i)=>norm(RT.typed[i]).toLowerCase()===norm(w.word).toLowerCase()).length;
      finishTask(right/it.words.length, it.words.map((w,i)=>`${w.word}: ${RT.typed[i]||"(blank)"}`).join("\n")); }
    else { RT.reveal = true; render(); }
    return;
  }
  if (act==="markw"){ RT.marks[+el.dataset.i] = +el.dataset.v; render(); if (+el.dataset.v===1) FX.tick(); return; }
  if (act==="mute"){ FX.toggle(); render(); if (!FX.muted) FX.tick(); return; }
  if (act==="dictdone"){ const right = RT.marks.filter(m=>m===1).length; finishTask(right/it.words.length, "(on paper) "+it.words.map((w,i)=>`${w.word}: ${RT.marks[i]?"got it":"missed"}`).join(", ")); return; }
  if (act==="openselfmode"){ RT.selfMode = true; render(); return; }
  if (act==="openself" || (act==="paperdone" && !RT.photo)){
    const list = it.lookFor || it.checklist || [1,2,3];
    const got = list.filter((_,i)=>RT.checks[i]).length;
    finishTask(clamp(0.4 + 0.6*got/list.length, 0, 1), "(on paper) self-check: "+got+" of "+list.length); return;
  }
  if (act==="orgsend"){
    if (!it || it.type!=="org") return;
    clearTimeout(RT.draftT); delete it._draft;
    const text = it.paragraphs.map((p,pi)=>p.slots.map((x,si)=>String(RT.org?.[orgKey(pi,si)]||"").trim()).join(" ")).join("\n\n");
    RT.typed = text;
    { const pi = personalInfo(text); if (pi){ RT.err = personalMsg(pi); render(); return; } }
    if (!S.sample){ finishTask(0.6, text); return; }
    RT.busy = true; RT.err = ""; render();
    try{
      const labels = it.paragraphs.flatMap((p,pi)=>p.slots.map(x=>`Paragraph ${pi+1}, ${p.name}: ${x.label}`));
      const it2 = Object.assign({}, it, {lookFor: labels, prompt: it.prompt+"\n(They typed this into a graphic organizer with one box for each sentence job. Judge whether each sentence does its job, whether the paragraphs hold together, and their ideas.)"});
      const f = await gradeOpen(k, it2, text, null);
      if (f.silly && !RT.sillyUsed && !RT.photoMode){ RT.sillyUsed = true; RT.busy = false; RT.sillyMsg = "That one was funny. Now try the real version, with your best serious try, and you can earn a Thoughtful Writer star. No stars were lost."; render(); return; }
      if (RT.sillyUsed && !f.silly) RT.redoUsed = true;
      RT.busy = false; RT.feedback = f; RT.sillyMsg = "";
      finishTask(f.score/3, text, [f.glow, f.grow, f.tryThis].filter(Boolean).join("\n"));
    }catch(e){ RT.busy = false; RT.err = sampleErrText(e); render(); }
    return;
  }
  if (act==="opensend" || act==="paperdone"){
    const photo = RT.mode==="paper" || it.type==="paper" ? RT.photo : null;
    if (photo) RT.sentPhoto = photo;
    const text = photo ? "" : ($("#openin")?.value || "");
    if (!photo){ RT.typed = text; if (!text.trim()){ RT.err = "Write something first."; render(); return; }
      if (openNeedsMin(it) && wc(text) < minOpen(k)){ RT.err = `Keep going! Write at least ${minOpen(k)} words. You have ${wc(text)}.`; render(); return; } const pi = personalInfo(text); if (pi){ RT.err = personalMsg(pi); render(); return; } }
    if (!S.sample){ finishTask(0.6, text); return; }
    RT.busy = true; RT.err = ""; render();
    try{
      const cpw = !!(k.current?.checkpoint && it.lookFor?.length);
      const f = await gradeOpen(k, it, text, photo, cpw ? {points:true} : null);
      RT.photoMode = !!photo;
      if (f.silly && !RT.sillyUsed && !RT.photoMode){ RT.sillyUsed = true; RT.busy = false; RT.sillyMsg = "That one was funny. Now try the real version, with your best serious try, and you can earn a Thoughtful Writer star. No stars were lost."; render(); return; }
      if (RT.sillyUsed && !f.silly) RT.redoUsed = true;
      RT.busy = false; RT.feedback = f; RT.sillyMsg = "";
      const sc = cpw && f.points?.length ? f.points.reduce((a,x)=>a+x.score,0) / (4*f.points.length) : f.score/3;
      finishTask(sc, photo ? "(photo) "+(f.transcript||"") : text, [f.glow, f.grow, f.tryThis, f.handwriting].filter(Boolean).join("\n"));
    }catch(e){ RT.busy = false; RT.err = sampleErrText(e); render(); }
    return;
  }
  if (act==="revskip"){ RT.revDone = true; RT.err = ""; render(); return; }
  if (act==="revsend"){
    const f0 = RT.feedback, paper = revisePaper(it), photo = paper ? RT.photo : null;
    if (paper && (!photo || photo===RT.sentPhoto)){ RT.err = "Snap a photo of your fixed paper first."; render(); return; }
    const text = paper ? "" : ($("#revin")?.value || "");
    if (!paper){ RT.revText = text; if (!text.trim() || norm(text)===norm(RT.typed)){ RT.err = "Make your fix in the box first, then send it."; render(); return; } }
    RT.busy = true; RT.err = ""; render();
    try{
      const before = String(RT.typed || f0.transcript || "").slice(0,1500);
      const it2 = Object.assign({}, it, {prompt: (it.prompt||it.instructions||"") + `\nThis is their REVISION. The earlier feedback asked them to: ${f0.grow||""} ${f0.tryThis||""}\nHer first try was:\n"""${before}"""\nScore the revised piece as a whole against the same bar. In glow, say exactly what got better (quote it). In grow, give the next step for another day, briefly.`});
      if (it.type==="org") it2.lookFor = it.paragraphs.flatMap((p,pi)=>p.slots.map(x=>`Paragraph ${pi+1}, ${p.name}: ${x.label}`));
      const f = await gradeOpen(k, it2, text, photo);
      RT.busy = false; RT.revDone = true; RT.revFeedback = f;
      k.stars += 1;
      if (f.score > f0.score){ bump(k,"revised"); const nb = checkBadges(k); S.sessBadges = (S.sessBadges||[]).concat(nb.map(b=>b.id)); nb.forEach((b,i)=>setTimeout(()=>{ FX.level(); FX.toast("New badge: "+b.name, "level"); }, 1800+i*1800)); }
      const sk = k.skills[it.skill];
      if (sk && f.score > f0.score){ sk.acc = Math.round(clamp(sk.acc + 0.3*(f.score - f0.score)/3, 0, 1)*100)/100; if (f.score===3) sk.level = clamp(Math.round((sk.level + 0.1)*100)/100, 1, 12); }
      if (k.recent?.[0]) k.recent[0].revision = {response: photo ? "(photo) "+(f.transcript||"") : text.slice(0,3000), score: Math.round(f.score/3*100)/100, feedback: [f.glow, f.grow].filter(Boolean).join("\n").slice(0,1200)};
      render(); FX.win(f.score >= 3); FX.toast("Bonus star for fixing it!", "level"); saveKid(k);
    }catch(e){ RT.busy = false; RT.revFails = (RT.revFails||0)+1; RT.err = sampleErrText(e); render(); }
    return;
  }
  // parent
  if (act==="preport"){ const kk = S.kids[S.parentTab];
    if (!S.sample){ S.reportErr = "Daily Quest can't reach its writing helper right now."; render(); return; }
    S.reportBusy = true; S.reportErr = ""; render();
    try{ const text = await writeReport(kk); kk.report = {text, day:dayKey()}; await saveKid(kk); }
    catch(e){ S.reportErr = sampleErrText(e); }
    S.reportBusy = false; if (S.view==="parent") render(); return; }
  if (act==="ptab2"){ S.ptab2 = el.dataset.v; render(); return; }
  if (act==="pfon"){ if (!window.MMWL?.portfolio) return; const kk = S.kids[S.parentTab]; ensurePortfolio(kk); kk.portfolio.on = true; await saveKid(kk); S.pf = null; render(); return; }
  if (act==="pfsave"){ const kk = S.kids[S.parentTab]; S.pfName = $("#pf-name").value.trim(); delete kk.portfolio.fullName; kk.portfolio.schoolYear = $("#pf-year").value.trim(); kk.portfolio.evalDate = $("#pf-date").value;
    await saveKid(kk); render(); setTimeout(()=>{ const m = $("#pfsaved"); if (m) m.textContent = "Saved"; }, 0); return; }
  if (act==="pfcp"){ const kk = S.kids[S.parentTab];
    if (!S.sample){ S.pfErr = "Daily Quest can't build the checkpoint right now."; render(); return; }
    S.pfBusy = el.dataset.s; S.pfErr = ""; render();
    try{ kk.next = await buildCheckpoint(kk, el.dataset.s); await saveKid(kk); }catch(e){ S.pfErr = e?.code ? sampleErrText(e) : "The checkpoint didn't build that time. Try again."; }
    S.pfBusy = null; if (S.view==="parent") render(); return; }
  if (act==="pfstar"){ const kk = S.kids[S.parentTab]; const s = S.pf?.samples?.find(x=>x._id===el.dataset.id); if (!s) return;
    s.starred = !s.starred; render(); try{ await pfCol(kk,"samples").doc(s._id).update({starred:s.starred}); }catch(e){} return; }
  if (act==="pfoff"){ const kk = S.kids[S.parentTab]; const what = $("#off-what").value.trim(); if (!what){ $("#offsaved").textContent = "Add what they did first."; return; }
    const fam = $("#off-std").value, date = $("#off-date").value || dayKey(), minutes = Math.max(0, parseInt($("#off-min").value)||0);
    const e = {date, ts: Date.parse(date+"T12:00")||Date.now(), minutes, kind:"offline", title:what, fam, code:codeFor(kk,fam), skillName:""};
    const id = await pfAdd(kk, "log", e); if (id){ S.pf.log.unshift(Object.assign({_id:id}, e)); S.pf.log.sort((a,b)=>(b.ts||0)-(a.ts||0)); }
    if (fam && !(kk.stdProg[fam]?.status && kk.stdProg[fam].status!=="none")){ kk.stdProg[fam] = {status:"introduced", date, history:[{status:"introduced", date}]}; await saveKid(kk); }
    render(); return; }
  if (act==="pfupload"){ const kk = S.kids[S.parentTab]; const f = $("#up-photo")?.files?.[0]; if (!f){ $("#upsaved").textContent = "Pick a photo first."; return; }
    const fam = $("#up-std").value, date = $("#up-date").value || dayKey(), title = $("#up-title").value.trim() || "Handwritten work";
    S.pfUp = true; render();
    const photoId = await storePhoto(f);
    if (photoId){ const s = {date, ts: Date.parse(date+"T12:00")||Date.now(), skill:"", skillName:"", fam, code:codeFor(kk,fam), group: fam==="C.1.1" ? "handwriting" : sampleGroup(fam,""), title, type:"upload", prompt:"", passage:"", original:"", text:"", transcript:"", photoId, score:null, feedback:"", checkpoint:"", starred:true};
      const id = await pfAdd(kk, "samples", s); if (id) S.pf.samples.unshift(Object.assign({_id:id}, s)); }
    S.pfUp = false; render(); setTimeout(()=>{ const m = $("#upsaved"); if (m) m.textContent = photoId ? "Saved and marked for the packet" : "That photo didn't save. Try again."; }, 0); return; }
  if (act==="pfnarr"){ const kk = S.kids[S.parentTab]; if (!S.sample){ S.pfMsg = "Daily Quest can't reach its writing helper right now."; render(); return; }
    S.pfNarr = true; S.pfMsg = ""; render();
    try{ kk.portfolio.narrative = await draftNarrative(kk); await saveKid(kk); S.pfMsg = "Drafted. Read it over and edit anything you'd like before downloading."; }catch(e){ S.pfMsg = sampleErrText(e); }
    S.pfNarr = false; if (S.view==="parent") render(); return; }
  if (act==="pfpdf"){ const kk = S.kids[S.parentTab]; const t = $("#pf-narr"); const nm = $("#pf-name"); if (nm) S.pfName = nm.value.trim(); if (t){ kk.portfolio.narrative = t.value; await saveKid(kk); }
    if (!S.dl){ S.pfMsg = "Downloading files isn't available in this view."; render(); return; }
    S.pfPdf = true; S.pfMsg = ""; render();
    try{ const blob = await buildPacket(kk); const yr = (kk.portfolio.schoolYear||"").replace(/[^0-9]+/g," ").trim().replace(/ /g," to ");
      await S.dl.save({filename:`${(S.pfName||kk.name).replace(/[^A-Za-z0-9 ._-]+/g,"")} Homeschool Portfolio ${yr}.pdf`, data: blob}); S.pfMsg = "Packet saved."; }
    catch(e){ S.pfMsg = e?.code==="declined" || e?.code==="cancelled" ? "" : "The packet didn't finish. Try again in a moment."; }
    S.pfPdf = false; if (S.view==="parent") render(); return; }
  if (act==="ptab"){ S.parentTab = el.dataset.id; S.formErr = ""; S.delAsk = null; render(); return; }
  if (act==="plvl"){ const kk = S.kids[S.parentTab]; const s = kk.skills[el.dataset.s]; s.level = clamp(Math.round((s.level + +el.dataset.v)*2)/2, 1, 12); kk.next = null; render(); saveKid(kk); return; }
  if (act==="psave"){ const kk = S.kids[S.parentTab];
    kk.age = clamp(parseInt($("#p-age").value)||kk.age, 4, 18); kk.grade = +$("#p-grade").value || kk.grade; kk.perSession = +$("#p-per").value; kk.holidays = HOLIDAYS.map(h=>h[0]).filter(h => $("#p-hol-"+h)?.checked); kk.xmas = kk.holidays.includes("christmas"); kk.traditions = $("#p-trad").value.trim().slice(0,200); delete kk.lens; kk.stdSet = $("#p-std").value; kk.lessonMode = $("#p-lesson").value; kk.readBoost = +$("#p-boost").value || 0; kk.scaffold = $("#p-scaf").value; kk.lockShop = $("#p-lock").checked;
    kk.interests = $("#p-int").value.trim(); kk.notes = $("#p-notes").value.trim(); kk.next = null;
    kk.minOpen = clamp(parseInt($("#p-minopen").value)||0, 0, 400); kk.minDetail = clamp(parseInt($("#p-mindet").value)||0, 0, 60);
    { const on = !!$("#p-fadeon")?.checked, days = +($("#p-fadedays")?.value||10);
      if (on && !(kk.fadeDays > 0)){ kk.fadeDays = days; kk.starBatches = starsLeft(kk) ? [{day:dayKey(), n:starsLeft(kk)}] : []; }
      else if (on) kk.fadeDays = days;
      else { kk.fadeDays = 0; delete kk.starBatches; } }
    readMix(kk); kk.projOn = !!$("#p-proj")?.checked; kk.projPaused = !!$("#p-projpause")?.checked;
    await saveKid(kk); $("#psaved").textContent = "Saved!"; FX.toast("Settings saved", "good"); return; }
  if (act==="mixsug"){ const kk = S.kids[S.parentTab], sg = mixSuggestion(kk); if (!sg || sg.none) return;
    kk.mix = Object.assign({quota:{}, cap:{}, priority:[], lessonFirst:[]}, kk.mix||{});
    for (const st of sg.strands){ kk.mix.quota[st] = 2; if ((kk.mix.cap[st]||0) && kk.mix.cap[st] < 2) kk.mix.cap[st] = 2; }
    if (sg.pri.length) kk.mix.priority = sg.pri;
    kk.next = null; await saveKid(kk); render(); FX.toast("Focus saved", "good"); return; }
  if (act==="pfresh"){ const kk = S.kids[S.parentTab]; kk.current = null; kk.next = null; await saveKid(kk); $("#psaved").textContent = "Next quest will be built fresh"; return; }
});
document.addEventListener("input", ev => { if (ev.target.id==="pf-narr"){ const kk = S.kids[S.parentTab]; if (kk?.portfolio) kk.portfolio.narrative = ev.target.value; } });
document.addEventListener("change", (ev) => {
  const el = ev.target;
  if (el.classList?.contains("pfov")){ const kk = S.kids[S.parentTab]; kk.portfolio.override = kk.portfolio.override || {};
    if (el.value) kk.portfolio.override[el.dataset.f] = {status:el.value, date:dayKey()}; else delete kk.portfolio.override[el.dataset.f];
    saveKid(kk); render(); return; }
  if (el.classList?.contains("gate")){ RT.gate = RT.gate || []; RT.gate[+el.dataset.i] = el.checked;
    const all = [...document.querySelectorAll("input.gate")].every(x=>x.checked);
    document.querySelectorAll(".gated").forEach(b => { if (b.dataset.act==="opensend" && RT.mode==="paper" && !RT.photo) return;
      if (b.dataset.act==="opensend" && RT.mode!=="paper"){ const c=S.kid?.current, it=c?.items?.[c.idx]; if (it && openNeedsMin(it) && wc($("#openin")?.value) < minOpen(S.kid)){ b.disabled = true; return; } } if (b.id==="orgsend"){ const c=S.kid?.current, it=c?.items?.[c.idx]; if (it){ const t=orgTotals(it); if (t.done<t.total){ b.disabled=true; return; } } } b.disabled = !all || !!RT.busy; });
    projUpdate(); if (el.checked) FX.tick(); return; }
  if (el.id==="petname" && S.kid){ S.kid.petName = el.value.trim().slice(0,24); saveKid(S.kid); }
  if (el.dataset?.act==="ptog"){ const kk = S.kids[S.parentTab]; kk.skills[el.dataset.s][el.dataset.f] = el.checked; kk.next = null; saveKid(kk); render(); }
  if (el.id==="photoin" && el.files?.[0]){ RT.photo = el.files[0]; if (RT.photoURL) URL.revokeObjectURL(RT.photoURL); RT.photoURL = URL.createObjectURL(RT.photo); RT.err=""; render(); }
});
document.addEventListener("keydown", (ev) => {
  if (ev.key==="Enter" && ev.target.id==="fixin"){ ev.preventDefault(); document.querySelector('[data-act="fixcheck"]')?.click(); }
  if (ev.key==="Enter" && /^dw\d+$/.test(ev.target.id||"")){ ev.preventDefault(); const nx = document.getElementById("dw"+(+ev.target.id.slice(2)+1)); if (nx) nx.focus(); }
});
// ====== Autosave drafts (open, fix, dictation and organizer tasks) ======
function draftFrom(it){
  if (it.type==="org") return RT.org && Object.values(RT.org).some(v => String(v||"").trim()) ? Object.assign({}, RT.org) : null;
  saveTyped(it);
  const t = RT.typed;
  const has = Array.isArray(t) ? t.some(x => String(x||"").trim()) : (String(t||"").trim() && t !== it.sentence);
  return has ? {typed:t} : null;
}
function flushDraft(){
  const k = S.kid, c = k?.current, it = c?.items?.[c.idx]; if (!it || RT.finished) return;
  clearTimeout(RT.draftT);
  const d = draftFrom(it); if (d){ it._draft = d; saveKid(k); }
}
function scheduleDraft(){ clearTimeout(RT.draftT); RT.draftT = setTimeout(flushDraft, 1500); }
document.addEventListener("input", ev => {
  const id = ev.target.id || "", c = S.kid?.current, it = c?.items?.[c.idx];
  if (!it || RT.finished) return;
  if (id==="openin"){ RT.typed = ev.target.value; const cb = document.getElementById("convbox"); if (cb) cb.innerHTML = convHTML(ev.target.value);
    if (openNeedsMin(it)){ const n = minOpen(S.kid), w = document.getElementById("wcount"); if (w) w.innerHTML = wcLine(ev.target.value, n); const b = document.querySelector('[data-act="opensend"]'); if (b) b.disabled = !!RT.busy || wc(ev.target.value) < n || ![...document.querySelectorAll("input.gate")].every(x=>x.checked); }
    scheduleDraft(); }
  else if (id==="fixin" || /^dw\d+$/.test(id)){ saveTyped(it); scheduleDraft(); }
});
document.addEventListener("input", ev => { if (ev.target.id==="revin"){ RT.revText = ev.target.value; const cb = document.getElementById("revconv"); if (cb) cb.innerHTML = convHTML(ev.target.value); } });
document.addEventListener("visibilitychange", () => { if (document.visibilityState==="hidden") flushDraft(); });
addEventListener("pagehide", flushDraft);
function sizeGrow(){ document.querySelectorAll("textarea.grow").forEach(t => { t.style.height = "auto"; t.style.height = t.scrollHeight + 4 + "px"; }); }
document.addEventListener("input", ev => { if (ev.target.matches?.("textarea.grow")){ ev.target.style.height = "auto"; ev.target.style.height = ev.target.scrollHeight + 4 + "px"; } });
function saveTyped(it){
  if (!it) return;
  if ($("#fixin")) RT.typed = $("#fixin").value;
  if ($("#openin")) RT.typed = $("#openin").value;
  if (it.type==="dictation" && $("#dw0")) RT.typed = it.words.map((_,i)=>$("#dw"+i)?.value||"");
}

// ====== Boot ======
S.loadDay = dayKey(); S.hiddenAt = 0;
function comeBackCheck(){
  const away = S.hiddenAt ? Date.now() - S.hiddenAt : 0;
  if (dayKey() !== S.loadDay || away > 3*3600*1000){
    try{ flushDraft(); }catch(e){}
    const go = () => { try{ sessionStorage.setItem("mmwl_back", JSON.stringify({kid:S.kid?.id||"", view:S.view})); }catch(e){} location.reload(); };
    (S.kid ? saveKid(S.kid).catch(()=>{}) : Promise.resolve()).finally(go);
    return true;
  }
  return false;
}
document.addEventListener("visibilitychange", () => { if (document.hidden) S.hiddenAt = Date.now(); else { comeBackCheck(); S.hiddenAt = 0; } });
window.addEventListener("pageshow", ev => { if (ev.persisted && dayKey() !== S.loadDay) location.reload(); });
(async function boot(){
  await initCaps();
  if (!MMWL.consent){ S.ob = {step:0, added:[]}; S.view = "onboard"; render(); return; }
  if (!kidIds().length){ S.afterPin = "onboard"; S.view = "pin"; render(); return; }
  try{ await Promise.all(kidIds().map(loadKid)); }
  catch(e){ S.view = "error"; S.errLogin = e.code==="logged_out"; S.errHead = e.code==="logged_out" ? "Please log in again" : "Daily Quest didn't open"; S.errText = e.code==="logged_out" ? "Your login timed out. Reload the page to log back in." : "Check your internet connection and reload the page."; render(); return; }
  S.parentTab = kidIds()[0] || "family";
  S.view = "landing";
  // coming back from "Get the update": return to the same kid and screen
  let back = null; try{ back = JSON.parse(sessionStorage.getItem("mmwl_back")||"null"); sessionStorage.removeItem("mmwl_back"); }catch(e){}
  if (back?.kid && S.kids[back.kid] && back.view!=="parent"){ S.kid = S.kids[back.kid];
    if (S.kid.current && (back.view==="task" || back.view==="kid")){ startRT(S.kid.current.items[S.kid.current.idx]); S.view = "task"; } else S.view = "kid"; }
  render();
})();
