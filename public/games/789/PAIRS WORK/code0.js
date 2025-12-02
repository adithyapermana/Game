gdjs.TitleScreenCode = {};
gdjs.TitleScreenCode.localVariables = [];
gdjs.TitleScreenCode.GDNewSpriteObjects1= [];
gdjs.TitleScreenCode.GDNewSpriteObjects2= [];
gdjs.TitleScreenCode.GDNewButtonObjects1= [];
gdjs.TitleScreenCode.GDNewButtonObjects2= [];
gdjs.TitleScreenCode.GDNewTextObjects1= [];
gdjs.TitleScreenCode.GDNewTextObjects2= [];
gdjs.TitleScreenCode.GDLEVEL2Objects1= [];
gdjs.TitleScreenCode.GDLEVEL2Objects2= [];
gdjs.TitleScreenCode.GDLEVEL1Objects1= [];
gdjs.TitleScreenCode.GDLEVEL1Objects2= [];
gdjs.TitleScreenCode.GDLEVEL_95953Objects1= [];
gdjs.TitleScreenCode.GDLEVEL_95953Objects2= [];


gdjs.TitleScreenCode.eventsList0 = function(runtimeScene) {

{


let isConditionTrue_0 = false;
isConditionTrue_0 = false;
isConditionTrue_0 = gdjs.evtTools.runtimeScene.sceneJustBegins(runtimeScene);
if (isConditionTrue_0) {
{gdjs.evtTools.sound.playSound(runtimeScene, "kids-game-gaming-background-music-297733.mp3", false, 100, 1);
}}

}


{

gdjs.copyArray(runtimeScene.getObjects("NewButton"), gdjs.TitleScreenCode.GDNewButtonObjects1);

let isConditionTrue_0 = false;
isConditionTrue_0 = false;
for (var i = 0, k = 0, l = gdjs.TitleScreenCode.GDNewButtonObjects1.length;i<l;++i) {
    if ( gdjs.TitleScreenCode.GDNewButtonObjects1[i].IsClicked((typeof eventsFunctionContext !== 'undefined' ? eventsFunctionContext : undefined)) ) {
        isConditionTrue_0 = true;
        gdjs.TitleScreenCode.GDNewButtonObjects1[k] = gdjs.TitleScreenCode.GDNewButtonObjects1[i];
        ++k;
    }
}
gdjs.TitleScreenCode.GDNewButtonObjects1.length = k;
if (isConditionTrue_0) {
{gdjs.evtTools.runtimeScene.replaceScene(runtimeScene, "TutorialScene", false);
}}

}


};

gdjs.TitleScreenCode.func = function(runtimeScene) {
runtimeScene.getOnceTriggers().startNewFrame();

gdjs.TitleScreenCode.GDNewSpriteObjects1.length = 0;
gdjs.TitleScreenCode.GDNewSpriteObjects2.length = 0;
gdjs.TitleScreenCode.GDNewButtonObjects1.length = 0;
gdjs.TitleScreenCode.GDNewButtonObjects2.length = 0;
gdjs.TitleScreenCode.GDNewTextObjects1.length = 0;
gdjs.TitleScreenCode.GDNewTextObjects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL2Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL2Objects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL1Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL1Objects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL_95953Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL_95953Objects2.length = 0;

gdjs.TitleScreenCode.eventsList0(runtimeScene);
gdjs.TitleScreenCode.GDNewSpriteObjects1.length = 0;
gdjs.TitleScreenCode.GDNewSpriteObjects2.length = 0;
gdjs.TitleScreenCode.GDNewButtonObjects1.length = 0;
gdjs.TitleScreenCode.GDNewButtonObjects2.length = 0;
gdjs.TitleScreenCode.GDNewTextObjects1.length = 0;
gdjs.TitleScreenCode.GDNewTextObjects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL2Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL2Objects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL1Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL1Objects2.length = 0;
gdjs.TitleScreenCode.GDLEVEL_95953Objects1.length = 0;
gdjs.TitleScreenCode.GDLEVEL_95953Objects2.length = 0;


return;

}

gdjs['TitleScreenCode'] = gdjs.TitleScreenCode;
