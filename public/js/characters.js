
/* =====================================================
   《職訓局求職大冒險》
   P1：四種背景身分角色資料
===================================================== */

const characters = {

    /* ---------------------------------
       角色 1：優化畢業生
    --------------------------------- */
    graduate: {
        id: "graduate",

        name: "優化畢業生",

        image: "images/characters/graduate.png",

        dialogue:
            "以前負責優化工作流程，現在輪到公司優化我的職位。",

        stats: {
            program: 35,
            sanity: 100,
            health: 90
        }
    },


    /* ---------------------------------
       角色 2：轉職初心勇者
    --------------------------------- */
    beginner: {
        id: "beginner",

        name: "轉職初心勇者",

        image: "images/characters/beginner.png",

        dialogue:
            "我以為學程式是改變人生，沒想到第一步是先懷疑人生。",

        stats: {
            program: 40,
            sanity: 70,
            health: 100
        }
    },


    /* ---------------------------------
       角色 3：輪班星人倖存者
    --------------------------------- */
    "shift-worker": {
        id: "shift-worker",

        name: "輪班星人倖存者",

        image: "images/characters/shift-worker.png",

        dialogue:
            "以前是輪班輪到懷疑人生，現在是寫 Code 寫到忘記人生。",

        stats: {
            program: 45,
            sanity: 85,
            health: 85
        }
    },


    /* ---------------------------------
       角色 4：滿級重練大佬
    --------------------------------- */
    veteran: {
        id: "veteran",

        name: "滿級重練大佬",

        image: "images/characters/veteran.png",

        dialogue:
            "我不是來學程式的，我只是想看看這次的老師會不會教得比 YouTube 好。",

        stats: {
            program: 65,
            sanity: 90,
            health: 80
        }
    }

};


/* =====================================================
   預設選擇角色
===================================================== */

const defaultCharacter = "graduate";
