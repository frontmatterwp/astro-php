<?php
namespace AstroValidation;
function f1315($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 252; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 8 > $__hbN) __oob($t1);
$l4 = unpack('P', $__hbM, $t1)[1];
$t2 = $l0 + 256; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 264; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 40; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 32; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 28; $t9 = ((($l2 + $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 24; $t11 = ($l2 + 8) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 16; $t13 = ($l4 ^ -1) & -9187201950435737472; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$l0 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
f1316(($l1 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t14 = $l1 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) === 0);
if ($t15) { break 2; }
$t16 = $l1 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 2; }
$t18 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l2 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = f1317(unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1]);
f306($l0, $t20);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
}

function f1316($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ((unpack('V', $__hbM, $t2)[1]) + 4294967260) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$l6 = unpack('P', $__hbM, $t4)[1];
do {
while (true) {
$t5 = ($l6 !== 0);
if ($t5) { break 2; }
$t6 = $l1 + 16; $t7 = ($l3 + 4294967044) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t8 = $l1 + 8; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4; if ($t10 + 8 > $__hbN) __oob($t10);
$l6 = ((unpack('P', $__hbM, $t10)[1]) ^ -1) & -9187201950435737472;
$t11 = $l1; $t12 = $l6; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l3 = ($l3 + 4294967008) & 0xFFFFFFFF;
$l4 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 24; $t14 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; $t16 = (__add64($l6, -1)) & $l6; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$l1 = ($l3 + (__mul32(((((__ctz64($l6)) & 0xFFFFFFFF)) >> (3 & 31)), 4294967260))) & 0xFFFFFFFF;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
} while (false);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
}

function f1317($l0, $l1) {
$t0 = f447(1076341, 36);
$t1 = f2633($t0, 1076377, 136);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f1318($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = __divu((((unpack('V', $__hbM, $t3)[1]) - $l2) & 0xFFFFFFFF), 96);
do {
while (true) {
$t4 = ($l0 === 0);
if ($t4) { break 2; }
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
f376($l3);
$l3 = ($l3 + 96) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1434(($l1 + 12) & 0xFFFFFFFF);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1319($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 224) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = 0 + 1067696; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
$t1 = $l6 + 8; $t2 = $l9; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = 0 + 1067688; if ($t3 + 8 > $__hbN) __oob($t3);
$l10 = unpack('P', $__hbM, $t3)[1];
$t4 = $l6; $t5 = $l10; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l6 + 16; $t7 = $l10; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l6 + 24; $t9 = $l9; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = f1314($l4, $l5);
$l7 = $t10;
f741(($l6 + 44) & 0xFFFFFFFF, $l1, $l4);
$t11 = $l0 + 72; $t12 = 256; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l0 + 64; $t14 = 0; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0 + 356; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 540; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 220; $t20 = 0; if ($t19 + 2 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255);
$t21 = $l0 + 216; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 212; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 208; $t26 = 1; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l0 + 200; $t28 = 1103806595072; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l0 + 192; $t30 = 4; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l0 + 184; $t32 = 0; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l0 + 176; $t34 = 17179869184; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l0 + 168; $t36 = 4; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l0 + 160; $t38 = 0; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l0 + 152; $t40 = 17179869184; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l0 + 136; $t42 = 2; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$l8 = (int)((__s32($l3) < __s32(0)));
$l5 = ($l8) ? 1064353 : $l2;
$t43 = $l0 + 56; $t44 = $l5; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$l8 = ($l5 + (($l8) ? 1 : $l3)) & 0xFFFFFFFF;
$t45 = $l0 + 52; $t46 = $l8; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 48; $t48 = $l5; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 44; $t50 = $l1; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 40; $t52 = 0; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l0 + 32; $t54 = 16; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l6; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l6 + 8; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l0 + 8; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l6 + 16; if ($t61 + 8 > $__hbN) __oob($t61);
$t62 = $l0 + 16; $t63 = unpack('P', $__hbM, $t61)[1]; if ($t62 + 8 > $__hbN) __oob($t62);
__st64($__hbM, $t62, $t63);
$t64 = $l6 + 24; if ($t64 + 8 > $__hbN) __oob($t64);
$t65 = $l0 + 24; $t66 = unpack('P', $__hbM, $t64)[1]; if ($t65 + 8 > $__hbN) __oob($t65);
__st64($__hbM, $t65, $t66);
$l5 = ($l8 + 4294967264) & 0xFFFFFFFF;
$t67 = $l0 + 60; $t68 = (($l5 > $l8)) ? 0 : $l5; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 336; $t70 = 4; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
$t71 = $l0 + 328; $t72 = 0; if ($t71 + 8 > $__hbN) __oob($t71);
__st64($__hbM, $t71, $t72);
$t73 = $l0 + 320; $t74 = 17179869184; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
$t75 = $l0 + 308; $t76 = $l3; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 304; $t78 = $l2; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 548; $t80 = 0; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 312; $t82 = 0; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0 + 288; $t84 = 0; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
$t85 = $l0 + 296; $t86 = 0; if ($t85 + 8 > $__hbN) __oob($t85);
__st64($__hbM, $t85, $t86);
$t87 = $l0 + 232; $t88 = 0; if ($t87 + 4 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255); $__hbM[$t87 + 1] = chr(($t88 >> 8) & 255); $__hbM[$t87 + 2] = chr(($t88 >> 16) & 255); $__hbM[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 224; $t90 = 68719476736; if ($t89 + 8 > $__hbN) __oob($t89);
__st64($__hbM, $t89, $t90);
$t91 = $l0 + 236; $t92 = $l10; if ($t91 + 8 > $__hbN) __oob($t91);
__st64($__hbM, $t91, $t92);
$t93 = $l0 + 244; $t94 = $l9; if ($t93 + 8 > $__hbN) __oob($t93);
__st64($__hbM, $t93, $t94);
$t95 = $l0 + 252; $t96 = $l10; if ($t95 + 8 > $__hbN) __oob($t95);
__st64($__hbM, $t95, $t96);
$t97 = $l0 + 260; $t98 = $l9; if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
$t99 = $l0 + 553; $t100 = $l7 & 255; if ($t99 + 1 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255);
$t101 = $l0 + 284; $t102 = 0; if ($t101 + 1 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255);
$t103 = $l0 + 544; $t104 = $l1; if ($t103 + 4 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255); $__hbM[$t103 + 1] = chr(($t104 >> 8) & 255); $__hbM[$t103 + 2] = chr(($t104 >> 16) & 255); $__hbM[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l0 + 276; $t106 = $l9; if ($t105 + 8 > $__hbN) __oob($t105);
__st64($__hbM, $t105, $t106);
$t107 = $l0 + 268; $t108 = $l10; if ($t107 + 8 > $__hbN) __oob($t107);
__st64($__hbM, $t107, $t108);
__copy($__hbM, ($l0 + 360) & 0xFFFFFFFF, ($l6 + 44) & 0xFFFFFFFF, 180);
$t109 = $l0 + 352; $t110 = 0; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0 + 344; $t112 = 17179869184; if ($t111 + 8 > $__hbN) __oob($t111);
__st64($__hbM, $t111, $t112);
$t113 = $l0 + 552; $t114 = (int)((($l4 & 255) !== 0)); if ($t113 + 1 > $__hbN) __oob($t113);
$__hbM[$t113] = chr($t114 & 255);
$__hbG0 = ($l6 + 224) & 0xFFFFFFFF;
}

function f1320($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__hbG0 - 480) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1310(($l2 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 312; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l4 = 0;
$t1 = $l1 + 312; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 316; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 300; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 296; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l1 + 320) & 0xFFFFFFFF;
f774($l5, $l4);
do {
do {
$t9 = $l1 + 160; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ((unpack('V', $__hbM, $t9)[1]) === 0);
if ($t10) { break 1; }
$t11 = $l1 + 296; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ord($__hbM[$t11]);
if ($t12) { break 1; }
$t13 = $l1 + 544; if ($t13 + 4 > $__hbN) __oob($t13);
f2567(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t13)[1]);
$t14 = $l1 + 540; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l2 + 112; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 304; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l2 + 28; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
f543(($l2 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
f306($l5, $l3);
$t20 = $l1 + 544; if ($t20 + 4 > $__hbN) __oob($t20);
f2567(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t20)[1]);
$t21 = $l1 + 540; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l2 + 112; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 304; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l2 + 28; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
} while (false);
$l4 = 1;
} while (false);
f1315($l1);
do {
$t27 = f1312($l1);
$l3 = $t27;
$t28 = ($l3 === 0);
if ($t28) { break 1; }
f773(($l1 + 152) & 0xFFFFFFFF);
$l4 = ($l1 + 320) & 0xFFFFFFFF;
f773($l4);
f306($l4, $l3);
$l4 = 1;
} while (false);
$l6 = 0;
$t29 = $l2 + 124; $t30 = 0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 116; $t32 = 17179869184; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
do {
do {
$t33 = $l1 + 160; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = unpack('V', $__hbM, $t33)[1];
if ($t34) { break 1; }
$t35 = $l1 + 328; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = ((unpack('V', $__hbM, $t35)[1]) === 0);
if ($t36) { break 2; }
} while (false);
$t37 = f1308($l1);
$l3 = $t37;
$t38 = ($l3 === 0);
if ($t38) { break 1; }
f306(($l2 + 116) & 0xFFFFFFFF, $l3);
$l6 = 1;
} while (false);
$l7 = ($l1 + 152) & 0xFFFFFFFF;
__copy($__hbM, ($l2 + 296) & 0xFFFFFFFF, ($l1 + 360) & 0xFFFFFFFF, 180);
f742(($l2 + 144) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t39 = $l2 + 280; if ($t39 + 1 > $__hbN) __oob($t39);
$l8 = ord($__hbM[$t39]);
$t40 = $l2 + 292; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l2 + 136; $t42 = unpack('V', $__hbM, $t40)[1]; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 284; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l2 + 128; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$l5 = 1;
do {
$t46 = $l2 + 124; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = ((unpack('V', $__hbM, $t46)[1]) === 1);
if ($t47) { break 1; }
$t48 = $l1 + 328; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l1 + 160; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l2 + 136; if ($t50 + 4 > $__hbN) __oob($t50);
f1321(($l2 + 116) & 0xFFFFFFFF, ((((unpack('V', $__hbM, $t48)[1]) + (unpack('V', $__hbM, $t49)[1])) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t50)[1])) & 0xFFFFFFFF);
f1322(($l2 + 116) & 0xFFFFFFFF, $l7);
f1322(($l2 + 116) & 0xFFFFFFFF, ($l1 + 320) & 0xFFFFFFFF);
f1322(($l2 + 116) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 281) & 0xFFFFFFFF;
$t51 = $l1 + 196; if ($t51 + 4 > $__hbN) __oob($t51);
$l9 = unpack('V', $__hbM, $t51)[1];
$t52 = $l1 + 196; $t53 = 0; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 188; if ($t54 + 8 > $__hbN) __oob($t54);
$l14 = unpack('P', $__hbM, $t54)[1];
$t55 = $l1 + 188; $t56 = 17179869184; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l2 + 304; $t58 = $l9; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 296; $t60 = $l14; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$l9 = ($l1 + 188) & 0xFFFFFFFF;
f1323(($l2 + 8) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t61 = $l2 + 12; if ($t61 + 4 > $__hbN) __oob($t61);
$l10 = unpack('V', $__hbM, $t61)[1];
$t62 = $l2 + 8; if ($t62 + 4 > $__hbN) __oob($t62);
$l11 = unpack('V', $__hbM, $t62)[1];
do {
$t63 = $l2 + 112; if ($t63 + 4 > $__hbN) __oob($t63);
$l12 = unpack('V', $__hbM, $t63)[1];
$t64 = f2791($l12);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$l12 = $l12 & 4294902015;
$l5 = 1;
do {
$t66 = $l8 & 1;
if ($t66) { break 1; }
$t67 = $l2 + 112; $t68 = $l12; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 340; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l2 + 304; $t71 = unpack('V', $__hbM, $t69)[1]; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 332; if ($t72 + 8 > $__hbN) __oob($t72);
$t73 = $l2 + 296; $t74 = unpack('P', $__hbM, $t72)[1]; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
f689(($l2 + 116) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$l5 = 0;
break 2;
} while (false);
$t75 = $l2 + 112; $t76 = $l12 | 256; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
f1322(($l2 + 116) & 0xFFFFFFFF, ($l1 + 164) & 0xFFFFFFFF);
} while (false);
$l12 = ($l1 + 312) & 0xFFFFFFFF;
$t77 = $l2 + 116; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l2 + 124; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = $l0 + 8; $t82 = unpack('V', $__hbM, $t80)[1]; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = (($l1 + (($l4) ? 544 : 216)) & 0xFFFFFFFF); if ($t83 + 4 > $__hbN) __oob($t83);
$l13 = unpack('V', $__hbM, $t83)[1];
__copy($__hbM, ($l0 + 152) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF, 96);
__copy($__hbM, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF, 136);
$t84 = $l0 + 148; $t85 = $l8; if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l0 + 273; $t87 = $l6; if ($t86 + 1 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255);
$t88 = $l0 + 272; $t89 = $l4; if ($t88 + 1 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255);
$t90 = $l0 + 268; $t91 = $l13; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 264; $t93 = 0; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 256; $t95 = 16; if ($t94 + 8 > $__hbN) __oob($t94);
__st64($__hbM, $t94, $t95);
$t96 = $l0 + 252; $t97 = $l10; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 248; $t99 = $l11; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3; if ($t100 + 2 > $__hbN) __oob($t100);
$t101 = $l0 + 149; $t102 = (ord($__hbM[$t100]) | (ord($__hbM[$t100 + 1]) << 8)); if ($t101 + 2 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255); $__hbM[$t101 + 1] = chr(($t102 >> 8) & 255);
$t103 = $l3 + 2; if ($t103 + 1 > $__hbN) __oob($t103);
$t104 = $l0 + 151; $t105 = ord($__hbM[$t103]); if ($t104 + 1 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255);
f545(($l2 + 128) & 0xFFFFFFFF);
f545($l7);
f545(($l1 + 164) & 0xFFFFFFFF);
f1324(($l1 + 176) & 0xFFFFFFFF);
f2666($l9);
f553($l1);
f553(($l1 + 16) & 0xFFFFFFFF);
f544(($l1 + 80) & 0xFFFFFFFF);
f545(($l1 + 320) & 0xFFFFFFFF);
do {
$t106 = ($l5 === 0);
if ($t106) { break 1; }
f545(($l1 + 332) & 0xFFFFFFFF);
} while (false);
f542($l12);
f551(($l1 + 224) & 0xFFFFFFFF);
f548(($l1 + 344) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 480) & 0xFFFFFFFF;
}

function f1321($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 4);
} while (false);
}

function f1322($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
f1369($l0, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
$t2 = $l1 + 8; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f1323($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ((unpack('V', $__hbM, $t0)[1]) <= $l3);
if ($t2) { break 1; }
f1535(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 4, 8);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 !== 4294967295);
if ($t4) { break 2; }
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f2937($l3, unpack('V', $__hbM, $t11)[1]);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1324($l0) {
f1536($l0, 4, 16);
}

function f1325($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 0;
$t0 = $l5 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$l8 = $l7 & (($l2 & 0xFFFFFFFF));
$t3 = $l5 + 16; $t4 = $l8; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l14 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t5 = $l4 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$l10 = 0;
do {
while (true) {
$t7 = (($l4 + $l8) & 0xFFFFFFFF); if ($t7 + 8 > $__hbN) __oob($t7);
$l15 = unpack('P', $__hbM, $t7)[1];
$t8 = $l5 + 24; $t9 = $l15; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$l2 = $l15 ^ $l14;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
$l11 = 0;
$l12 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l7;
global $__hbT;
$t11 = ($__hbT[$l9])($l3, $l12);
$t12 = $t11;
if ($t12) { break 4; }
$l2 = (__add64($l2, -1)) & $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t13 = ($l6 === 1);
if ($t13) { break 1; }
f1405(($l5 + 8) & 0xFFFFFFFF, $l1, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t14 = $l5 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l13 = unpack('V', $__hbM, $t14)[1];
$t15 = $l5 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((unpack('V', $__hbM, $t15)[1]) === 1);
if ($t16) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t17 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t17) { break 2; }
$l6 = 1;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t18 = $l5 + 20; $t19 = $l10; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
$t20 = $l5 + 16; $t21 = $l8; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
continue 2;
} while (false);
break;
}
$l11 = 1;
$t22 = f732($l1, $l13);
$l12 = $t22;
} while (false);
$t23 = $l0 + 4; $t24 = $l12; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l11; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f1326($l0) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
return (($l0 > 96)) ? ((int)(($l0 < 123))) : ((($l0 > 64)) ? ((int)(($l0 < 91))) : ((int)((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
}

function f1327($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 128;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = __divs32((($l3 - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 36);
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
$t2 = $l4; if ($t2 + 8 > $__hbN) __oob($t2);
$l5 = unpack('P', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = ($l3 + ((($l1 + 4294967288) & 0xFFFFFFFF) & (unpack('V', $__hbM, $t3)[1]))) & 0xFFFFFFFF;
$t4 = $l3; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = (((__ctz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
$l5 = unpack('P', $__hbM, $t4)[1];
$t6 = ((($t5 + ((((__clz64((($l5 & ($l5 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) > 7);
if ($t6) { break 1; }
$t7 = $l0 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = ((unpack('V', $__hbM, $t7)[1]) + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l2 = 255;
} while (false);
$t10 = $l4; $t11 = $l2; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = (($l3 + 8) & 0xFFFFFFFF); $t13 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 12; $t16 = ((unpack('V', $__hbM, $t14)[1]) + 4294967295) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
}

function f1328($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 4);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1329($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 8);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1330($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 16);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1331($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = f985(ord($__hbM[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = f371($l0);
$l1 = $t3;
} while (false);
return $l1;
}

function f1332($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = $l3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 2; } elseif ($t1 === 9) { break 6; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 6; } elseif ($t1 === 14) { break 5; } else { break 6; }
} while (false);
$t2 = $l1 & 64;
if ($t2) { break 6; }
do {
$t3 = (($l1 & 128) === 0);
if ($t3) { break 1; }
$t4 = f1333($l2, 12);
$l1 = $t4;
break 8;
} while (false);
$t5 = (($l1 & 16384) === 0);
if ($t5) { break 8; }
$t6 = f1333($l2, 1);
$l1 = $t6;
break 7;
} while (false);
do {
$t7 = (($l1 & 14) === 0);
if ($t7) { break 1; }
$t8 = f1334($l2);
$l1 = $t8;
break 7;
} while (false);
do {
$t9 = (($l1 & 128) === 0);
if ($t9) { break 1; }
$t10 = f1333($l2, 12);
$l1 = $t10;
break 7;
} while (false);
do {
$t11 = (($l1 & 16) === 0);
if ($t11) { break 1; }
$t12 = f1333($l2, 10);
$l1 = $t12;
break 7;
} while (false);
do {
$t13 = (($l1 & 16384) === 0);
if ($t13) { break 1; }
$t14 = f1333($l2, 1);
$l1 = $t14;
break 7;
} while (false);
do {
$t15 = (($l1 & 32) === 0);
if ($t15) { break 1; }
$t16 = f1333($l2, 9);
$l1 = $t16;
break 7;
} while (false);
do {
$t17 = (($l1 & 256) === 0);
if ($t17) { break 1; }
$t18 = f1333($l2, 2);
$l1 = $t18;
break 7;
} while (false);
$t19 = (($l1 & 64) === 0);
if ($t19) { break 7; }
$t20 = f1333($l2, 0);
$l1 = $t20;
break 6;
} while (false);
$t21 = $l1 & 16;
if ($t21) { break 4; }
do {
$t22 = (($l1 & 32) === 0);
if ($t22) { break 1; }
$t23 = f1333($l2, 9);
$l1 = $t23;
break 6;
} while (false);
do {
$t24 = (($l1 & 256) === 0);
if ($t24) { break 1; }
$t25 = f1333($l2, 2);
$l1 = $t25;
break 6;
} while (false);
do {
$t26 = (($l1 & 16384) === 0);
if ($t26) { break 1; }
$t27 = f1333($l2, 1);
$l1 = $t27;
break 6;
} while (false);
$t28 = (($l1 & 128) === 0);
if ($t28) { break 6; }
$t29 = f1333($l2, 12);
$l1 = $t29;
break 5;
} while (false);
$t30 = $l1 & 128;
if ($t30) { break 3; }
do {
$t31 = (($l1 & 32) === 0);
if ($t31) { break 1; }
$t32 = f1333($l2, 9);
$l1 = $t32;
break 5;
} while (false);
do {
$t33 = (($l1 & 16384) === 0);
if ($t33) { break 1; }
$t34 = f1333($l2, 1);
$l1 = $t34;
break 5;
} while (false);
$t35 = (($l1 & 256) === 0);
if ($t35) { break 5; }
$t36 = f1333($l2, 2);
$l1 = $t36;
break 4;
} while (false);
$t37 = (__s32((__s16_32($l1 & 65535))) <= __s32(4294967295));
if ($t37) { break 2; }
do {
$t38 = (($l1 & 1) === 0);
if ($t38) { break 1; }
$t39 = f1333($l2, 4);
$l1 = $t39;
break 4;
} while (false);
do {
$t40 = (($l1 & 64) === 0);
if ($t40) { break 1; }
$t41 = f1333($l2, 0);
$l1 = $t41;
break 4;
} while (false);
$t42 = (($l1 & 256) === 0);
if ($t42) { break 4; }
$t43 = f1333($l2, 2);
$l1 = $t43;
break 3;
} while (false);
$t44 = f645($l3);
$l3 = $t44 & 65535;
$t45 = (($l3 & $l1) !== $l3);
if ($t45) { break 3; }
} while (false);
$t46 = f1068($l2);
$l1 = $t46;
} while (false);
f306(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
}

function f1333($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 3; $t1 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 28; $t3 = 21; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 20; $t5 = 21; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 16; $t7 = ($l0 + 8) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 24; $t9 = ($l2 + 3) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
f743(($l2 + 4) & 0xFFFFFFFF, 1063436, ($l2 + 16) & 0xFFFFFFFF);
$t10 = f510(1081366, ($l2 + 4) & 0xFFFFFFFF);
$t11 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f2628($t10, unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
$l0 = $t13;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1334($l0) {
global $__hbM, $__hbN;
$t0 = f509(1080870, 4, 1080874, 36);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2628($t0, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$t4 = f2633($t3, 1076311, 30);
return $t4;
}

function f1335($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = (($l7 & 255) === 10);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = (($l7 & 255) === 87);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$t6 = (($l7 & 255) !== 87);
if ($t6) { break 2; }
break 3;
} while (false);
f764($l5, $l1);
$t7 = $l5 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 109);
if ($t8) { break 2; }
$t9 = $l2;
if ($t9) { break 2; }
} while (false);
$t10 = f1337($l1);
$t11 = $t10;
if ($t11) { break 3; }
} while (false);
$t12 = $l0 + 8; $t13 = 255; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
break 3;
} while (false);
do {
$t14 = $l3;
if ($t14) { break 1; }
$t15 = $l0 + 8; $t16 = 255; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
break 3;
} while (false);
$t17 = f389($l1);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = $l0 + 8; $t20 = 255; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
break 2;
} while (false);
$t21 = $l1 + 548; if ($t21 + 4 > $__hbN) __oob($t21);
f1338($l0, $l1, $l7, $l6, unpack('V', $__hbM, $t21)[1]);
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1336($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$l1 = ($l0 + 4294967194) & 0xFFFFFFFF;
$t1 = ($l1 > 7);
if ($t1) { break 1; }
$t2 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 193;
if ($t2) { break 2; }
} while (false);
$t3 = ($l0 === 143);
if ($t3) { break 1; }
$l1 = (int)(($l0 === 166));
$t4 = $l1;
if ($t4) { break 1; }
$s0 = $l1 | (((int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l0 + 4294967292) & 0xFFFFFFFF) & 255) < 88))));
return $s0;
} while (false);
return 1;
}

function f1337($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = f985(ord($__hbM[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = f387($l0);
$l1 = $t3;
} while (false);
return $l1;
}

function f1338($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = f1342($l2);
$l2 = $t0;
$t1 = (($l2 & 255) !== 255);
if ($t1) { break 1; }
f243($l1);
$l2 = 0;
} while (false);
$t2 = $l0 + 8; $t3 = $l2; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l0 + 4; $t5 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f1339($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 1;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$t1 = ($l0 === 108);
if ($t1) { break 1; }
$t2 = ($l0 === 166);
if ($t2) { break 1; }
$l1 = ((int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l0 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
} while (false);
return $l1;
}

function f1340($l0) {
global $__hbM, $__hbN;
$l1 = 0;
f337($l0);
$l1 = 0;
do {
$t0 = $l0 + 297; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (ord($__hbM[$t0])) & 1;
if ($t1) { break 1; }
$t2 = f1336($l0);
$l1 = $t2;
} while (false);
return $l1;
}

function f1341($l0) {
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l0 = $l0 & 255;
$t0 = ($l0 + 4294967217) & 0xFFFFFFFF;
if ($t0 === 0) { break 12; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 2; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 13; } elseif ($t0 === 6) { break 14; } elseif ($t0 === 7) { break 15; } elseif ($t0 === 8) { break 16; } else { break 1; }
} while (false);
$l1 = 512;
do {
$t1 = ($l0 + 4294967286) & 0xFFFFFFFF;
if ($t1 === 0) { break 17; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
do {
$t2 = ($l0 + 4294967250) & 0xFFFFFFFF;
if ($t2 === 0) { break 7; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 8; } else { break 1; }
} while (false);
do {
$t3 = ($l0 + 4294967232) & 0xFFFFFFFF;
if ($t3 === 0) { break 10; } elseif ($t3 === 1) { break 11; } else { break 1; }
} while (false);
$t4 = ($l0 === 18);
if ($t4) { break 3; }
$t5 = ($l0 === 25);
if ($t5) { break 4; }
$t6 = ($l0 === 39);
if ($t6) { break 5; }
$t7 = ($l0 === 56);
if ($t7) { break 8; }
} while (false);
f2953(1067337, 40, 1089440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 8192;
return $s0;
} while (false);
$s0 = 32768;
return $s0;
} while (false);
$s0 = 1024;
return $s0;
} while (false);
$s0 = 256;
return $s0;
} while (false);
$s0 = 16384;
return $s0;
} while (false);
$s0 = 64;
return $s0;
} while (false);
$s0 = 1;
return $s0;
} while (false);
$s0 = 2048;
return $s0;
} while (false);
$s0 = 32;
return $s0;
} while (false);
$s0 = 128;
return $s0;
} while (false);
$s0 = 2;
return $s0;
} while (false);
$s0 = 4;
return $s0;
} while (false);
$s0 = 8;
return $s0;
} while (false);
$l1 = 16;
} while (false);
return $l1;
}

function f1342($l0) {
$l1 = 0;
$l1 = 255;
do {
do {
do {
do {
do {
do {
do {
$l0 = $l0 & 255;
$t0 = ($l0 + 4294967217) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 7; } elseif ($t0 === 2) { break 7; } elseif ($t0 === 3) { break 7; } elseif ($t0 === 4) { break 7; } elseif ($t0 === 5) { break 3; } elseif ($t0 === 6) { break 4; } elseif ($t0 === 7) { break 5; } elseif ($t0 === 8) { break 6; } else { break 1; }
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = ($l0 + 4294967286) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 16; } elseif ($t1 === 2) { break 16; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
do {
$t2 = ($l0 + 4294967250) & 0xFFFFFFFF;
if ($t2 === 0) { break 7; } elseif ($t2 === 1) { break 16; } elseif ($t2 === 2) { break 16; } elseif ($t2 === 3) { break 8; } else { break 1; }
} while (false);
do {
$t3 = ($l0 + 4294967232) & 0xFFFFFFFF;
if ($t3 === 0) { break 9; } elseif ($t3 === 1) { break 10; } else { break 1; }
} while (false);
$t4 = ($l0 === 18);
if ($t4) { break 3; }
$t5 = ($l0 === 25);
if ($t5) { break 4; }
$t6 = ($l0 === 39);
if ($t6) { break 5; }
$t7 = ($l0 !== 56);
if ($t7) { break 15; }
$s0 = 4;
return $s0;
} while (false);
$s0 = 3;
return $s0;
} while (false);
$s0 = 13;
return $s0;
} while (false);
$s0 = 14;
return $s0;
} while (false);
$s0 = 5;
return $s0;
} while (false);
$s0 = 2;
return $s0;
} while (false);
$s0 = 1;
return $s0;
} while (false);
$s0 = 0;
return $s0;
} while (false);
$s0 = 11;
return $s0;
} while (false);
$s0 = 9;
return $s0;
} while (false);
$s0 = 12;
return $s0;
} while (false);
$s0 = 7;
return $s0;
} while (false);
$s0 = 8;
return $s0;
} while (false);
$s0 = 6;
return $s0;
} while (false);
$l1 = 10;
} while (false);
return $l1;
}

function f1343($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1538($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = ($l1 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f1344($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$t0 = $l0 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 8; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = 65536; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f1345($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1346(($l3 + 56) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l3 + 60; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2) { break 1; }
f1347(($l3 + 64) & 0xFFFFFFFF, $l0, $l2);
$t3 = $l3 + 84; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
do {
$t4 = $l3 + 80; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (((unpack('V', $__hbM, $t4)[1]) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l3 + 88; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$l4 = ($l4 + 8) & 0xFFFFFFFF;
f2577(($l3 + 16) & 0xFFFFFFFF, $l4);
$t7 = $l3 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l6 = unpack('V', $__hbM, $t8)[1];
f2577(($l3 + 8) & 0xFFFFFFFF, $l4);
$t9 = $l3 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 304; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 308; if ($t12 + 4 > $__hbN) __oob($t12);
f2784($l3, unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
$t13 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1348($l6, $l5, $l2, $l1, unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
$t16 = f269($l0, $t15);
$l0 = $t16;
break 4;
} while (false);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t17 = f1349($l5, $l6);
$t18 = $t17;
if ($t18) { break 2; }
f2577(($l3 + 48) & 0xFFFFFFFF, $l5);
$t19 = $l3 + 52; if ($t19 + 4 > $__hbN) __oob($t19);
$l7 = unpack('V', $__hbM, $t19)[1];
$t20 = $l3 + 48; if ($t20 + 4 > $__hbN) __oob($t20);
$l8 = unpack('V', $__hbM, $t20)[1];
f2577(($l3 + 40) & 0xFFFFFFFF, $l6);
$t21 = $l3 + 44; if ($t21 + 4 > $__hbN) __oob($t21);
$l6 = unpack('V', $__hbM, $t21)[1];
$t22 = $l3 + 40; if ($t22 + 4 > $__hbN) __oob($t22);
$l9 = unpack('V', $__hbM, $t22)[1];
f2577(($l3 + 32) & 0xFFFFFFFF, $l5);
$t23 = $l3 + 32; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l3 + 36; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 304; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 308; if ($t26 + 4 > $__hbN) __oob($t26);
f2784(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1], unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1]);
$t27 = $l3 + 24; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l3 + 28; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = f1348($l8, $l7, $l9, $l6, unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t29);
break 2;
} while (false);
$l2 = 0;
$t30 = $l3 + 72; $t31 = 0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 64; $t33 = 4; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l0 + 544; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l3 + 76; $t36 = unpack('V', $__hbM, $t34)[1]; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l0 + 544; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l0 + 548; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = f405(unpack('V', $__hbM, $t37)[1], $l1, unpack('V', $__hbM, $t38)[1], $l4, ($l3 + 64) & 0xFFFFFFFF, $l2);
$l0 = $t39;
} while (false);
$__hbG0 = ($l3 + 96) & 0xFFFFFFFF;
return $l0;
}

function f1346($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1361(($l4 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l6 = ord($__hbM[$t1]);
do {
do {
$t2 = $l1 + 552; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === 1);
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t4 = f1001($l1);
$l7 = $t4;
} while (false);
f1357(($l4 + 16) & 0xFFFFFFFF, $l1);
$t5 = f334($l1, 141);
$l8 = $t5;
do {
do {
do {
$t6 = $l3;
if ($t6) { break 1; }
$t7 = $l8;
if ($t7) { break 2; }
} while (false);
f780($l1, 130);
break 2;
} while (false);
f283($l1, 130);
} while (false);
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f411(unpack('V', $__hbM, $t8)[1], $l2, unpack('V', $__hbM, $t9)[1], $l6, $l5, $l7, ($l4 + 16) & 0xFFFFFFFF);
$l1 = $t10;
$t11 = $l0 + 4; $t12 = $l8; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1347($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 12; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
while (true) {
$t7 = $l1 + 288; if ($t7 + 8 > $__hbN) __oob($t7);
$l7 = unpack('P', $__hbM, $t7)[1];
do {
do {
do {
do {
$t8 = $l1 + 312; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = unpack('V', $__hbM, $t8)[1];
if ($t9) { break 1; }
do {
do {
do {
do {
do {
$t10 = $l1 + 296; if ($t10 + 8 > $__hbN) __oob($t10);
$l4 = (((unpack('P', $__hbM, $t10)[1]) & 0xFFFFFFFF)) & 255;
$t11 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 5; } else { break 1; }
} while (false);
$t12 = ($l4 === 167);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 5;
} while (false);
$t19 = f745($l1);
f286($l3, 0, $t19);
continue 7;
} while (false);
f337($l1);
$l4 = ($l7 & 0xFFFFFFFF);
$t20 = $l1 + 296; if ($t20 + 1 > $__hbN) __oob($t20);
$l5 = ord($__hbM[$t20]);
$t21 = ($l5 === 130);
if ($t21) { break 4; }
$t22 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t22) { break 5; }
$l6 = ($l0 + 16) & 0xFFFFFFFF;
do {
$t23 = ($l5 === 141);
if ($t23) { break 1; }
$t24 = $l3 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l3; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
f248($l6, $l1);
break 4;
} while (false);
f337($l1);
f1364($l6, $l1, $l4, $l2);
$t30 = $l3 + 8; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l3; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l0; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
break 3;
} while (false);
f337($l1);
$l4 = ($l7 & 0xFFFFFFFF);
do {
$t36 = f334($l1, 102);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = f1365($l1, $l4, 1);
f286($l3, 3, $t38);
continue 6;
} while (false);
$t39 = f750($l1, $l4);
f286($l3, 4, $t39);
continue 5;
} while (false);
$t40 = $l3 + 8; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l0 + 8; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l3; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l0 + 28; $t47 = 4294967295; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 20; $t49 = $l7; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l0 + 16; $t51 = 1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t52 = f1350($l1, $l4, 1);
f286($l3, 2, $t52);
continue 2;
} while (false);
$t53 = f1345($l1, $l4, 1);
f286($l3, 1, $t53);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1348($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 16; $t1 = $l5; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1063974, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l5 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1062620, ($l6 + 20) & 0xFFFFFFFF);
f2780(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l0, $l1, 1072169, 11);
$t13 = f440($l5, ($l6 + 20) & 0xFFFFFFFF);
$l5 = $t13;
$__hbG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l5;
}

function f1349($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
$t3 = (($l2 & 255) === 0);
if ($t3) { break 5; }
break 7;
} while (false);
$t4 = (($l2 & 255) !== 1);
if ($t4) { break 6; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f1352(((unpack('V', $__hbM, $t5)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t6)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t7;
return $s0;
} while (false);
$l3 = 0;
$t8 = (($l2 & 255) !== 2);
if ($t8) { break 4; }
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = f381(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 4; }
$t13 = f381(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$s0 = $t13;
return $s0;
} while (false);
$t14 = (($l2 & 255) !== 3);
if ($t14) { break 4; }
$t15 = $l0 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = f1353(unpack('V', $__hbM, $t15)[1], unpack('V', $__hbM, $t16)[1]);
$s0 = $t17;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 4));
return $s0;
} while (false);
$t18 = $l0 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = f381(((unpack('V', $__hbM, $t18)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t19)[1]) + 8) & 0xFFFFFFFF);
$l3 = $t20;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return 0;
}

function f1350($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
f780($l0, 130);
$t0 = $l3 + 16; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 12; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f1347(($l3 + 20) & 0xFFFFFFFF, $l0, $l2);
$t7 = $l3 + 40; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
do {
do {
$t8 = $l3 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l3 + 44; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l3 + 56; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
break 2;
} while (false);
f2577($l3, ($l2 + 8) & 0xFFFFFFFF);
$t13 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1351($l1, $l4, unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t15);
$t16 = $l3 + 60; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 56; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = unpack('V', $__hbM, $t21)[1];
} while (false);
$t22 = $l3 + 52; $t23 = $l2; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 544; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 548; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = f812(unpack('V', $__hbM, $t24)[1], $l1, unpack('V', $__hbM, $t25)[1], ($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l0 = $t26;
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l0;
}

function f1351($l0, $l1, $l2, $l3) {
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f447(1075312, 52);
$l5 = $t0;
f391($l4, $l2, $l3, 1075364, 14);
f393(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1072169, 11);
$t1 = f440($l5, $l4);
$l3 = $t1;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

