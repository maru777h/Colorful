console.log("script.js loaded");

import { drawer } from "../js/header/drawer.js";
drawer(); //SPヘッダーのドロワー開閉

import { dropdown } from "../js/header/dropdown.js";
dropdown(); //ヘッダーナビのドロップダウン開閉

import { accordion } from "../js/header/accordion.js";
accordion(); //ドロワーナビのアコーディオン開閉
import { loading } from "./top/loading.js";
import { scroll } from "../js/top/scroll.js";
import { problems } from "../js/top/problems.js";
import { flow } from "./top/flow.js";
import { features } from "../js/top/features.js";

// 下層ページ
import { pageFlowStep } from "./page-flow/step.js";
import { blog_accordion } from "./page-blog/accordion.js";

loading(); //loading
scroll(); //scroll
problems(); //top-problems
features(); //top-features
flow(); //top-flow

// 下層ページ
pageFlowStep(); // page-flow step
blog_accordion(); // page-blog accordion
