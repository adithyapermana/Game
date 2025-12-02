gdjs.TutorialSceneCode = {};
gdjs.TutorialSceneCode.localVariables = [];
gdjs.TutorialSceneCode.GDNewSpriteObjects1= [];
gdjs.TutorialSceneCode.GDNewSpriteObjects2= [];
gdjs.TutorialSceneCode.GDNewButtonObjects1= [];
gdjs.TutorialSceneCode.GDNewButtonObjects2= [];
gdjs.TutorialSceneCode.GDLEVEL2Objects1= [];
gdjs.TutorialSceneCode.GDLEVEL2Objects2= [];
gdjs.TutorialSceneCode.GDLEVEL1Objects1= [];
gdjs.TutorialSceneCode.GDLEVEL1Objects2= [];
gdjs.TutorialSceneCode.GDLEVEL_95953Objects1= [];
gdjs.TutorialSceneCode.GDLEVEL_95953Objects2= [];


gdjs.TutorialSceneCode.eventsList0 = function(runtimeScene) {

{

gdjs.copyArray(runtimeScene.getObjects("NewButton"), gdjs.TutorialSceneCode.GDNewButtonObjects1);

let isConditionTrue_0 = false;
isConditionTrue_0 = false;
for (var i = 0, k = 0, l = gdjs.TutorialSceneCode.GDNewButtonObjects1.length;i<l;++i) {
    if ( gdjs.TutorialSceneCode.GDNewButtonObjects1[i].IsClicked((typeof eventsFunctionContext !== 'undefined' ? eventsFunctionContext : undefined)) ) {
        isConditionTrue_0 = true;
        gdjs.TutorialSceneCode.GDNewButtonObjects1[k] = gdjs.TutorialSceneCode.GDNewButtonObjects1[i];
        ++k;
    }
}
gdjs.TutorialSceneCode.GDNewButtonObjects1.length = k;
if (isConditionTrue_0) {
{gdjs.evtTools.runtimeScene.replaceScene(runtimeScene, "Level 1", false);
}}

}


};

gdjs.TutorialSceneCode.func = function(runtimeScene) {
runtimeScene.getOnceTriggers().startNewFrame();

gdjs.TutorialSceneCode.GDNewSpriteObjects1.length = 0;
gdjs.TutorialSceneCode.GDNewSpriteObjects2.length = 0;
gdjs.TutorialSceneCode.GDNewButtonObjects1.length = 0;
gdjs.TutorialSceneCode.GDNewButtonObjects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL2Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL2Objects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL1Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL1Objects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL_95953Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL_95953Objects2.length = 0;

gdjs.TutorialSceneCode.eventsList0(runtimeScene);
gdjs.TutorialSceneCode.GDNewSpriteObjects1.length = 0;
gdjs.TutorialSceneCode.GDNewSpriteObjects2.length = 0;
gdjs.TutorialSceneCode.GDNewButtonObjects1.length = 0;
gdjs.TutorialSceneCode.GDNewButtonObjects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL2Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL2Objects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL1Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL1Objects2.length = 0;
gdjs.TutorialSceneCode.GDLEVEL_95953Objects1.length = 0;
gdjs.TutorialSceneCode.GDLEVEL_95953Objects2.length = 0;


return;

}

gdjs['TutorialSceneCode'] = gdjs.TutorialSceneCode;
