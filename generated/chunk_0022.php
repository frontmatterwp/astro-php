<?php
namespace AstroValidation;
function f858($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l7;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 312; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) !== 129);
if ($t4) { break 1; }
f764(($l7 + 32) & 0xFFFFFFFF, $l1);
do {
$t5 = $l7 + 40; if ($t5 + 1 > $__hbN) __oob($t5);
$l9 = ord($__hbM[$t5]);
$t6 = ($l9 === 108);
if ($t6) { break 1; }
$t7 = (($l9 & 254) === 162);
if ($t7) { break 1; }
$t8 = ($l9 === 166);
if ($t8) { break 1; }
$t9 = (((($l9 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t9) { break 1; }
$t10 = (((($l9 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t10) { break 3; }
} while (false);
f337($l1);
$l9 = 1;
$t11 = $l5; $t12 = 1; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l1 + 296; if ($t13 + 8 > $__hbN) __oob($t13);
$l14 = unpack('P', $__hbM, $t13)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$t14 = (($l10 & 255) === 166);
if ($t14) { break 11; }
$t15 = (((($l10 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t15) { break 11; }
$t16 = (((($l10 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t16) { break 3; }
break 11;
} while (false);
$l9 = 0;
$t17 = f334($l1, 101);
$t18 = $t17;
if ($t18) { break 10; }
} while (false);
$t19 = $l1 + 296; if ($t19 + 8 > $__hbN) __oob($t19);
$l14 = unpack('P', $__hbM, $t19)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l9 = 0;
$t20 = $l1 + 553; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = (ord($__hbM[$t20])) & 16;
if ($t21) { break 2; }
} while (false);
$t22 = (($l10 & 255) === 108);
if ($t22) { break 5; }
} while (false);
do {
do {
do {
do {
$t23 = (($l10 & 254) === 162);
if ($t23) { break 1; }
$t24 = $l9;
if ($t24) { break 5; }
$t25 = $l1 + 552; if ($t25 + 1 > $__hbN) __oob($t25);
$t26 = (((ord($__hbM[$t25])) & 1) === 0);
if ($t26) { break 5; }
do {
$t27 = (($l14 & 256) !== 0);
if ($t27) { break 1; }
$t28 = f334($l1, 96);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = $l1 + 296; if ($t30 + 1 > $__hbN) __oob($t30);
$l10 = ord($__hbM[$t30]);
} while (false);
do {
$l9 = $l10 & 255;
$t31 = ($l9 === 107);
if ($t31) { break 1; }
$t32 = ($l9 !== 135);
if ($t32) { break 6; }
} while (false);
$t33 = f373($l1);
$l11 = $t33;
$t34 = ($l11 === 0);
if ($t34) { break 5; }
$t35 = $l1 + 548; if ($t35 + 4 > $__hbN) __oob($t35);
$l12 = unpack('V', $__hbM, $t35)[1];
$t36 = $l1 + 544; if ($t36 + 4 > $__hbN) __oob($t36);
$l13 = unpack('V', $__hbM, $t36)[1];
$t37 = $l13 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$l10 = unpack('V', $__hbM, $t37)[1];
$t38 = $l10 + 16; if ($t38 + 4 > $__hbN) __oob($t38);
$l9 = unpack('V', $__hbM, $t38)[1];
$t39 = ($l9 < 24);
if ($t39) { break 3; }
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t40 = $l10; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = ($l9 < (unpack('V', $__hbM, $t40)[1]));
if ($t41) { break 3; }
$t42 = $l10 + 16; $t43 = $l9; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
break 4;
} while (false);
$l9 = 0;
$t44 = (($l3 & 255) === 38);
if ($t44) { break 5; }
$l10 = $l4;
break 6;
} while (false);
$t45 = $l1 + 548; if ($t45 + 4 > $__hbN) __oob($t45);
$l11 = unpack('V', $__hbM, $t45)[1];
do {
do {
$t46 = $l1 + 544; if ($t46 + 4 > $__hbN) __oob($t46);
$l12 = unpack('V', $__hbM, $t46)[1];
$t47 = $l12 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$l10 = unpack('V', $__hbM, $t47)[1];
$t48 = $l10 + 16; if ($t48 + 4 > $__hbN) __oob($t48);
$l9 = unpack('V', $__hbM, $t48)[1];
$t49 = ($l9 < 20);
if ($t49) { break 1; }
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t50 = $l10; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = ($l9 < (unpack('V', $__hbM, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l10 + 16; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
break 2;
} while (false);
$t54 = f2853($l12, 4, 20);
$l9 = $t54;
$t55 = ($l9 === 0);
if ($t55) { break 8; }
} while (false);
$t56 = $l9 + 16; $t57 = 4294967295; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l9 + 12; $t59 = $l4; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l9 + 8; $t61 = $l3; if ($t60 + 1 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255);
$t62 = $l9 + 4; $t63 = $l11; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l9; $t65 = $l2; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$l3 = 37;
$l4 = $l9;
continue 10;
} while (false);
$t66 = f2853($l13, 4, 24);
$l9 = $t66;
$t67 = ($l9 === 0);
if ($t67) { break 6; }
} while (false);
$t68 = $l9 + 20; $t69 = 4294967295; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l9 + 16; $t71 = $l11; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l9 + 12; $t73 = $l4; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l9 + 8; $t75 = $l3; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$t76 = $l9 + 4; $t77 = $l12; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l9; $t79 = $l2; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$l3 = 38;
$l4 = $l9;
continue 8;
} while (false);
$t80 = $l0 + 4; $t81 = $l4; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = $l3; if ($t82 + 1 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255);
$__hbG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t84 = $l4 + 16; if ($t84 + 4 > $__hbN) __oob($t84);
$l9 = unpack('V', $__hbM, $t84)[1];
$t85 = $l4 + 12; if ($t85 + 4 > $__hbN) __oob($t85);
$l10 = unpack('V', $__hbM, $t85)[1];
$t86 = $l4 + 8; if ($t86 + 1 > $__hbN) __oob($t86);
$l3 = ord($__hbM[$t86]);
} while (false);
$t87 = $l5; if ($t87 + 1 > $__hbN) __oob($t87);
f866(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, ord($__hbM[$t87]), $l9);
$l3 = 26;
$t88 = $l7 + 28; if ($t88 + 4 > $__hbN) __oob($t88);
$l4 = unpack('V', $__hbM, $t88)[1];
continue 5;
} while (false);
$t89 = (($l3 & 255) !== 38);
if ($t89) { break 2; }
$t90 = $l1 + 548; if ($t90 + 4 > $__hbN) __oob($t90);
$t91 = f932($l2, unpack('V', $__hbM, $t90)[1]);
f306($l8, $t91);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f933(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t92 = $l7 + 20; if ($t92 + 4 > $__hbN) __oob($t92);
$l4 = unpack('V', $__hbM, $t92)[1];
$t93 = $l7 + 16; if ($t93 + 1 > $__hbN) __oob($t93);
$l3 = ord($__hbM[$t93]);
continue 2;
} while (false);
do {
$t94 = (($l3 & 255) !== 38);
if ($t94) { break 1; }
$t95 = $l1 + 548; if ($t95 + 4 > $__hbN) __oob($t95);
$t96 = f932($l2, unpack('V', $__hbM, $t95)[1]);
f306($l8, $t96);
} while (false);
f934(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t97 = $l7 + 12; if ($t97 + 4 > $__hbN) __oob($t97);
$l4 = unpack('V', $__hbM, $t97)[1];
$t98 = $l7 + 8; if ($t98 + 1 > $__hbN) __oob($t98);
$l3 = ord($__hbM[$t98]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f859($l0, $l1) {
$t0 = f447(1077646, 43);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f860($l0, $l1) {
$t0 = f447(1072020, 50);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f861($l0, $l1) {
$t0 = f447(1073960, 34);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1073994, 26);
return $t2;
}

function f862($l0, $l1) {
$t0 = f447(1074020, 64);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f863($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f775(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
f297($l1, $l2);
$t3 = f413($l5, $l4);
$t4 = $l0 + 16; $t5 = $t3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 12; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 8; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l6; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f864($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (((((ord($__hbM[$t0])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t1) { break 1; }
f253($l0, $l1);
break 2;
} while (false);
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t2 = $l0 + 20; $t3 = 4294967295; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l2 + 20; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f865($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 1;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) + 4294967207) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
f265($l0, $l1);
return;
} while (false);
$l2 = 0;
} while (false);
f337($l1);
$t3 = $l0 + 12; $t4 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
$t5 = $l0 + 8; $t6 = 4294967295; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
}

function f866($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l7;
f867(($l7 + 4) & 0xFFFFFFFF, $l1, 1);
$t0 = $l1 + 548; if ($t0 + 4 > $__hbN) __oob($t0);
$l8 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l7 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l7 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f868(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t4);
} while (false);
do {
do {
do {
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l9 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l1 < 68);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t9 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l5 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l9, 4, 68);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = $l1 + 16; $t16 = $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 12; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 8; $t20 = $l3; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 4; $t22 = $l8; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1; $t24 = $l2; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
__copy($__hbM, ($l1 + 20) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, 44);
$t25 = $l1 + 64; $t26 = 4294967295; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l1; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = 26; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$__hbG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f867($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l11 = unpack('P', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 1; }
} while (false);
f2957(1069096, 129, 1069160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l5 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l6 < 32);
if ($t6) { break 1; }
$l6 = (($l6 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t7 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l6 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l5 + 16; $t10 = $l6; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l4, 4, 32);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 3; }
} while (false);
$t13 = $l3 + 72; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l6 + 24; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3 + 64; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l6 + 16; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l3 + 56; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l6 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l3 + 48; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l6; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l1 + 544; if ($t25 + 4 > $__hbN) __oob($t25);
$l5 = unpack('V', $__hbM, $t25)[1];
$l2 = 1;
$l7 = 4;
$l8 = 0;
$l9 = 0;
$l10 = 1;
break 4;
} while (false);
do {
do {
$t26 = $l1 + 544; if ($t26 + 4 > $__hbN) __oob($t26);
$l5 = unpack('V', $__hbM, $t26)[1];
$t27 = $l5 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$l4 = unpack('V', $__hbM, $t27)[1];
$t28 = $l4 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l6 = unpack('V', $__hbM, $t28)[1];
$t29 = ($l6 < 8);
if ($t29) { break 1; }
$l6 = (($l6 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t30 = $l4; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ($l6 < (unpack('V', $__hbM, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l4 + 16; $t33 = $l6; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = f2853($l5, 4, 8);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l3 + 28; $t37 = $l5; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 20; $t39 = 4294967296; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l3 + 16; $t41 = $l6; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
do {
do {
$t42 = $l1 + 544; if ($t42 + 4 > $__hbN) __oob($t42);
$l5 = unpack('V', $__hbM, $t42)[1];
$t43 = $l5 + 8; if ($t43 + 4 > $__hbN) __oob($t43);
$l4 = unpack('V', $__hbM, $t43)[1];
$t44 = $l4 + 16; if ($t44 + 4 > $__hbN) __oob($t44);
$l6 = unpack('V', $__hbM, $t44)[1];
$t45 = ($l6 < 64);
if ($t45) { break 1; }
$l6 = (($l6 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t46 = $l4; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = ($l6 < (unpack('V', $__hbM, $t46)[1]));
if ($t47) { break 1; }
$t48 = $l4 + 16; $t49 = $l6; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = f2853($l5, 4, 64);
$l6 = $t50;
$t51 = ($l6 === 0);
if ($t51) { break 2; }
} while (false);
$t52 = $l3 + 44; $t53 = $l5; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 36; $t55 = 8589934592; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l3 + 32; $t57 = $l6; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t58 = $l1 + 553; if ($t58 + 1 > $__hbN) __oob($t58);
$l6 = ord($__hbM[$t58]);
$t59 = $l1 + 553; $t60 = $l6 | 1; if ($t59 + 1 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255);
f830(($l3 + 8) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 12; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
$t62 = $l3 + 8; if ($t62 + 1 > $__hbN) __oob($t62);
$l5 = ord($__hbM[$t62]);
$t63 = $l1 + 553; $t64 = $l6; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
f286(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
f803($l1);
while (true) {
$t65 = $l1 + 312; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = unpack('V', $__hbM, $t65)[1];
if ($t66) { break 3; }
do {
do {
do {
$t67 = $l1 + 296; if ($t67 + 1 > $__hbN) __oob($t67);
$t68 = ((ord($__hbM[$t67])) + 4294967132) & 0xFFFFFFFF;
if ($t68 === 0) { break 2; } elseif ($t68 === 1) { break 3; } else { break 1; }
} while (false);
f283($l1, 165);
break 5;
} while (false);
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t69 = $l1 + 553; if ($t69 + 1 > $__hbN) __oob($t69);
$l6 = ord($__hbM[$t69]);
$t70 = $l1 + 553; $t71 = $l6 | 1; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
f830($l3, $l1);
$t72 = $l3 + 4; if ($t72 + 4 > $__hbN) __oob($t72);
$l4 = unpack('V', $__hbM, $t72)[1];
$t73 = $l3; if ($t73 + 1 > $__hbN) __oob($t73);
$l5 = ord($__hbM[$t73]);
$t74 = $l1 + 553; $t75 = $l6; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
f286(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
f803($l1);
continue 2;
} while (false);
break;
}
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = $l3 + 28; if ($t76 + 4 > $__hbN) __oob($t76);
$l5 = unpack('V', $__hbM, $t76)[1];
$t77 = $l3 + 24; if ($t77 + 4 > $__hbN) __oob($t77);
$l8 = unpack('V', $__hbM, $t77)[1];
$t78 = $l3 + 20; if ($t78 + 4 > $__hbN) __oob($t78);
$l9 = unpack('V', $__hbM, $t78)[1];
$t79 = $l3 + 16; if ($t79 + 4 > $__hbN) __oob($t79);
$l7 = unpack('V', $__hbM, $t79)[1];
$t80 = $l3 + 44; if ($t80 + 4 > $__hbN) __oob($t80);
$l4 = unpack('V', $__hbM, $t80)[1];
$t81 = $l3 + 40; if ($t81 + 4 > $__hbN) __oob($t81);
$l2 = unpack('V', $__hbM, $t81)[1];
$t82 = $l3 + 36; if ($t82 + 4 > $__hbN) __oob($t82);
$l10 = unpack('V', $__hbM, $t82)[1];
$t83 = $l3 + 32; if ($t83 + 4 > $__hbN) __oob($t83);
$l6 = unpack('V', $__hbM, $t83)[1];
} while (false);
$t84 = $l0 + 40; $t85 = 4294967295; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 36; $t87 = $l5; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 32; $t89 = $l8; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 28; $t91 = $l9; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 24; $t93 = $l7; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 20; $t95 = $l4; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 16; $t97 = $l2; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 12; $t99 = $l10; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 8; $t101 = $l6; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l11; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 548; if ($t104 + 4 > $__hbN) __oob($t104);
$t105 = $l0 + 4; $t106 = unpack('V', $__hbM, $t104)[1]; if ($t105 + 4 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255); $__hbM[$t105 + 1] = chr(($t106 >> 8) & 255); $__hbM[$t105 + 2] = chr(($t106 >> 16) & 255); $__hbM[$t105 + 3] = chr(($t106 >> 24) & 255);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
}

function f868($l0, $l1) {
$t0 = f447(1079553, 66);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f869($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 544; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f819(unpack('V', $__hbM, $t1)[1], $l2, unpack('V', $__hbM, $t2)[1]);
$t4 = $l0 + 4; $t5 = $t3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = 27; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
}

function f870($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f283($l1, 108);
$t1 = $l1 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
$t2 = $l1 + 553; $t3 = $l3 | 1; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$l4 = ($l7 & 0xFFFFFFFF);
f312(($l2 + 12) & 0xFFFFFFFF, $l1, 131, 100, $l4, ((__shru64($l7, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 553; $t5 = $l3; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
do {
$t6 = $l2 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l2 + 32; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
f871(($l2 + 36) & 0xFFFFFFFF, ($l1 + 268) & 0xFFFFFFFF, $l4, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1]);
} while (false);
f283($l1, 131);
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l1 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$t12 = $l6 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l1 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l1 < 28);
if ($t14) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t15 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l1 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l3 + 16; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l6, 4, 28);
$l1 = $t19;
$t20 = $l1;
if ($t20) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 4; $t22 = $l5; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 12; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l1 + 8; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l2 + 20; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l1 + 16; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l1 + 24; $t32 = 4294967295; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 10; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f871($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = 1;
f462($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1067524);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l7 = ($l6 + $l8) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$l9 = ord($__hbM[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l7; $t15 = $l10; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__hbM, $t16)[1]) & (($l8 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__hbM, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__hbM, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = 0;
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l1 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l1 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t31 = $l6; if ($t31 + 8 > $__hbN) __oob($t31);
$l11 = unpack('P', $__hbM, $t31)[1];
$t32 = (($l1 + 4294967292) & 0xFFFFFFFF); $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6; $t35 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l11; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
} while (false);
$t38 = $l0; $t39 = $l7; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f872($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (ord($__hbM[$t0])) & 4;
if ($t1) { break 1; }
$t2 = f842($l1);
$t3 = $t2;
if ($t3) { break 2; }
f873(($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
$t4 = $l3 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 24; if ($t5 + 1 > $__hbN) __oob($t5);
$l2 = ord($__hbM[$t5]);
break 3;
} while (false);
$t6 = $l1 + 288; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
f337($l1);
$t7 = $l1 + 288; if ($t7 + 4 > $__hbN) __oob($t7);
f874(($l3 + 40) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t7)[1]);
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 40; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = $l3 + 44; if ($t11 + 4 > $__hbN) __oob($t11);
f810(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t8)[1], $l2, unpack('V', $__hbM, $t9)[1], ord($__hbM[$t10]), unpack('V', $__hbM, $t11)[1]);
$l2 = 13;
$t12 = $l3 + 36; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
break 2;
} while (false);
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l6 = unpack('P', $__hbM, $t13)[1];
$l2 = ($l6 & 0xFFFFFFFF);
do {
do {
$t14 = $l1 + 553; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = (__s32((__s8_32(ord($__hbM[$t14])))) < __s32(0));
if ($t15) { break 1; }
$t16 = f875($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t16);
break 2;
} while (false);
$t17 = $l1 + 536; $t18 = 1; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = f875($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
f729($l1, $t19);
} while (false);
f337($l1);
$t20 = $l1 + 553; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = $l1 + 553; $t22 = (ord($__hbM[$t20])) | 4; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 288; if ($t23 + 4 > $__hbN) __oob($t23);
f874(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t23)[1]);
$t24 = $l3 + 20; if ($t24 + 4 > $__hbN) __oob($t24);
$l4 = unpack('V', $__hbM, $t24)[1];
$t25 = $l3 + 16; if ($t25 + 1 > $__hbN) __oob($t25);
$l5 = ord($__hbM[$t25]);
$t26 = $l1 + 553; if ($t26 + 1 > $__hbN) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__hbM[$t26])) & 251; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l1 + 544; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l1 + 548; if ($t30 + 4 > $__hbN) __oob($t30);
f810(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t29)[1], $l2, unpack('V', $__hbM, $t30)[1], $l5, $l4);
$l2 = 13;
$t31 = $l3 + 12; if ($t31 + 4 > $__hbN) __oob($t31);
$l1 = unpack('V', $__hbM, $t31)[1];
} while (false);
$t32 = $l0; $t33 = $l2; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f873($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = ((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t1 = ($l5 === 113);
if ($t1) { break 1; }
$t2 = ($l5 === 124);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l7 = unpack('P', $__hbM, $t3)[1];
do {
$t4 = (($l4 & 255) !== 107);
if ($t4) { break 1; }
$t5 = $l1 + 542; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) << (16 & 31)) & 0xFFFFFFFF;
if ($t6) { break 3; }
} while (false);
f835(($l3 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l3 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3 + 24; if ($t8 + 1 > $__hbN) __oob($t8);
$l4 = ord($__hbM[$t8]);
do {
$t9 = $l1 + 296; if ($t9 + 8 > $__hbN) __oob($t9);
$l8 = unpack('P', $__hbM, $t9)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$l5 = $l6 & 255;
$t10 = ($l5 === 113);
if ($t10) { break 1; }
$t11 = ($l5 !== 124);
if ($t11) { break 4; }
} while (false);
$t12 = (($l8 & 256) !== 0);
if ($t12) { break 3; }
$t13 = f888($l6);
$l5 = $t13;
f337($l1);
f889(($l3 + 16) & 0xFFFFFFFF, $l4, $l2, $l1);
$l4 = 29;
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l3 + 16; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = $l3 + 20; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = f811(unpack('V', $__hbM, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__hbM, $t15)[1], $l5, 0, ord($__hbM[$t16]), unpack('V', $__hbM, $t17)[1]);
$l2 = $t18;
break 3;
} while (false);
$t19 = f888($l4);
$l5 = $t19;
f337($l1);
f874(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t20 = $l3 + 40; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = $l3 + 44; if ($t21 + 4 > $__hbN) __oob($t21);
f889(($l3 + 32) & 0xFFFFFFFF, ord($__hbM[$t20]), unpack('V', $__hbM, $t21)[1], $l1);
$l4 = 29;
$t22 = $l1 + 544; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 548; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l3 + 32; if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = $l3 + 36; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = f811(unpack('V', $__hbM, $t22)[1], $l2, unpack('V', $__hbM, $t23)[1], $l5, 1, ord($__hbM[$t24]), unpack('V', $__hbM, $t25)[1]);
$l2 = $t26;
break 2;
} while (false);
f890(($l3 + 8) & 0xFFFFFFFF, $l1);
$t27 = $l3 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$l2 = unpack('V', $__hbM, $t27)[1];
$t28 = $l3 + 8; if ($t28 + 1 > $__hbN) __oob($t28);
$l4 = ord($__hbM[$t28]);
} while (false);
$t29 = $l0; $t30 = $l4; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = $l0 + 4; $t32 = $l2; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f874($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = f844($l1);
$t1 = $t0;
if ($t1) { break 1; }
f884(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
break 2;
} while (false);
f873($l3, $l1, $l2);
$t4 = $l3 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$l2 = ord($__hbM[$t5]);
} while (false);
$t6 = $l0; $t7 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f875($l0, $l1) {
$t0 = f447(1072566, 79);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1072645, 79);
return $t2;
}

function f876($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = f877($l4);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = $l3 & 4;
do {
do {
do {
$t4 = $l3 & 2;
if ($t4) { break 1; }
$l6 = (int)((($l4 & 255) === 88));
$t5 = $l6;
if ($t5) { break 2; }
$t6 = $l5;
if ($t6) { break 2; }
$t7 = (($l4 & 255) === 5);
if ($t7) { break 4; }
break 3;
} while (false);
$t8 = (($l4 & 255) !== 5);
if ($t8) { break 2; }
$t9 = $l5;
if ($t9) { break 2; }
break 3;
} while (false);
$t10 = $l6;
if ($t10) { break 2; }
} while (false);
f253($l0, $l1);
break 2;
} while (false);
f836($l1, $l4, $l3);
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t11 = $l0 + 20; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 12; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$l1 = ($l2 + 20) & 0xFFFFFFFF;
$t16 = $l1; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f877($l0) {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t0) { break 1; }
$t1 = f892($l0);
$l1 = $t1 ^ 1;
} while (false);
return $l1;
}

function f878($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
f283($l1, 110);
f830(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
f284($l1, 133, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
$t3 = $l0 + 4; $t4 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f879($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l12 = unpack('P', $__hbM, $t0)[1];
$l4 = ($l12 & 0xFFFFFFFF);
$l5 = (($l4 + 94) & 0xFFFFFFFF) & 255;
$t1 = ($l5 >= 4);
if ($t1) { break 1; }
$t2 = $l1 + 304; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 308; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l13 = unpack('P', $__hbM, $t4)[1];
$l6 = ((($l13 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$t5 = $l5 + 1090860; if ($t5 + 1 > $__hbN) __oob($t5);
$l7 = ord($__hbM[$t5]);
f757(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], $l6, ((((__shru64($l13, 32)) & 0xFFFFFFFF)) - $l7) & 0xFFFFFFFF, 1069060);
$l8 = 0;
$t6 = $l3 + 36; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 32; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
do {
$t8 = (((int)((($l12 & 65536) === 0))) === 0);
if ($t8) { break 1; }
$l10 = $l5;
$l11 = $l9;
break 4;
} while (false);
f789(($l3 + 24) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l10 = unpack('V', $__hbM, $t9)[1];
$t10 = $l3 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$l11 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l11 === 0);
if ($t11) { break 2; }
$t12 = f400($l9, $l5, 13);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
f672(($l3 + 52) & 0xFFFFFFFF, $l9, $l5, 1068435, 2, 1069076, 1);
f2580(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t15 = $l3 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l3 + 20; if ($t16 + 4 > $__hbN) __oob($t16);
f673(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__hbM, $t15)[1], unpack('V', $__hbM, $t16)[1], 13, 1069076, 1);
f2580(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t17 = $l3 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l3 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
f880($l3, unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1], $l8);
$t19 = $l3 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$l9 = unpack('V', $__hbM, $t20)[1];
f541(($l3 + 40) & 0xFFFFFFFF);
f541(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
f2953(1067337, 40, 1069080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 299; if ($t21 + 1 > $__hbN) __oob($t21);
$l8 = (ord($__hbM[$t21])) & 1;
} while (false);
f337($l1);
$t22 = $l1 + 548; if ($t22 + 4 > $__hbN) __oob($t22);
$l7 = ((unpack('V', $__hbM, $t22)[1]) - $l7) & 0xFFFFFFFF;
do {
$t23 = $l2;
if ($t23) { break 1; }
$t24 = $l11;
if ($t24) { break 1; }
$t25 = f881($l6, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$t26 = $l0 + 29; $t27 = $l8; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l0 + 24; $t29 = 4294967295; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 20; $t31 = $l10; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 16; $t33 = $l11; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 12; $t35 = $l5; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 8; $t37 = $l9; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l7; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = $l4 & 255;
$t42 = $l0 + 28; $t43 = ((int)(($l1 === 162))) | ((int)(($l1 === 165))); if ($t42 + 1 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255);
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
}

function f880($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 > $l5);
if ($t2) { break 1; }
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l3, 1, $l2);
$l5 = $t7;
$t8 = ($l5 === 0);
if ($t8) { break 2; }
} while (false);
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 4; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f881($l0, $l1) {
$t0 = f447(1073033, 48);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f882($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = f883(((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF));
$l3 = $t2;
f337($l1);
$t3 = $l1 + 206; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = $l1 + 288; if ($t4 + 4 > $__hbN) __oob($t4);
f884($l2, $l1, unpack('V', $__hbM, $t4)[1]);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 12; $t7 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2; if ($t8 + 1 > $__hbN) __oob($t8);
$l6 = ord($__hbM[$t8]);
$t9 = $l2 + 8; $t10 = $l6; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$l3 = $l3 & 255;
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
f885(($l2 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 8; if ($t13 + 1 > $__hbN) __oob($t13);
$l6 = ord($__hbM[$t13]);
} while (false);
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f820(unpack('V', $__hbM, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__hbM, $t15)[1], $l3, $l6, $l5);
$t17 = $l0 + 4; $t18 = $t16; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = 28; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f883($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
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
$t2 = ($l0 + 4294967262) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
do {
$t3 = ($l0 !== 14);
if ($t3) { break 1; }
$l0 = 6;
break 9;
} while (false);
$t4 = ($l0 === 96);
if ($t4) { break 4; }
$t5 = ($l0 === 112);
if ($t5) { break 5; }
$t6 = ($l0 === 123);
if ($t6) { break 6; }
$t7 = ($l0 === 147);
if ($t7) { break 7; }
} while (false);
$t8 = $l1 + 12; $t9 = 23; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 8; $t11 = ($l1 + 7) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f2957(1049253, ($l1 + 8) & 0xFFFFFFFF, 1083600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 4;
break 6;
} while (false);
$l0 = 5;
break 5;
} while (false);
$l0 = 2;
break 4;
} while (false);
$l0 = 1;
break 3;
} while (false);
$l0 = 0;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f884($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = f845($l4);
$t2 = $t1;
if ($t2) { break 1; }
do {
do {
$l4 = $l4 & 255;
$t3 = ($l4 === 5);
if ($t3) { break 1; }
$t4 = ($l4 === 107);
if ($t4) { break 2; }
f873(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t5 = $l3 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l4 = ord($__hbM[$t6]);
break 6;
} while (false);
f872(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l3 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$l4 = ord($__hbM[$t8]);
break 5;
} while (false);
$t9 = $l1 + 542; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10) { break 2; }
$t11 = $l1 + 552; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ord($__hbM[$t11]);
if ($t12) { break 3; }
f374(($l3 + 64) & 0xFFFFFFFF, $l1);
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l5 = unpack('P', $__hbM, $t13)[1];
f890(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
$t14 = $l1 + 312; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) === 0);
if ($t15) { break 1; }
f348($l1, ($l3 + 64) & 0xFFFFFFFF);
f250(($l3 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 44; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l3 + 40; if ($t17 + 1 > $__hbN) __oob($t17);
$l4 = ord($__hbM[$t17]);
break 5;
} while (false);
$t18 = $l1 + 548; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f935(($l5 & 0xFFFFFFFF), unpack('V', $__hbM, $t18)[1]);
f271(($l3 + 32) & 0xFFFFFFFF, $l1, $t19);
$t20 = $l3 + 36; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = $l3 + 32; if ($t21 + 1 > $__hbN) __oob($t21);
$l4 = ord($__hbM[$t21]);
f376(($l3 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
f882($l3, $l1);
$l4 = 28;
$t22 = $l3 + 4; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
break 3;
} while (false);
f890(($l3 + 56) & 0xFFFFFFFF, $l1);
$t23 = $l3 + 60; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
$t24 = $l3 + 56; if ($t24 + 1 > $__hbN) __oob($t24);
$l4 = ord($__hbM[$t24]);
break 2;
} while (false);
f936(($l3 + 24) & 0xFFFFFFFF, $l1);
$l4 = 36;
$t25 = $l3 + 28; if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
} while (false);
$t26 = $l0; $t27 = $l4; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$__hbG0 = ($l3 + 144) & 0xFFFFFFFF;
}

function f885($l0) {
global $__hbM, $__hbN;
do {
do {
do {
do {
while (true) {
do {
$t0 = f2556($l0);
$l0 = $t0;
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) + 4294967282) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 6; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 6; } elseif ($t2 === 7) { break 1; } elseif ($t2 === 8) { break 4; } else { break 6; }
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = ((unpack('V', $__hbM, $t3)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (unpack('V', $__hbM, $t4)[1]) + 41; $t6 = 1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (unpack('V', $__hbM, $t7)[1]) + 40; $t9 = 1; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
break 2;
} while (false);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l0 = unpack('V', $__hbM, $t10)[1];
$t11 = $l0 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ord($__hbM[$t11]);
if ($t12) { break 1; }
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = (unpack('V', $__hbM, $t13)[1]) + 41; $t15 = 1; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
return;
} while (false);
}

function f886($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
do {
do {
$l7 = $l4 & 255;
$t0 = ((($l7 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t0) { break 1; }
do {
$t1 = ($l7 === 37);
if ($t1) { break 1; }
$t2 = ($l7 !== 15);
if ($t2) { break 3; }
$l4 = 16;
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f756(unpack('V', $__hbM, $t3)[1], $l2, $l3, 0, $l5);
$l5 = $t4;
break 3;
} while (false);
$l4 = 16;
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f756(unpack('V', $__hbM, $t5)[1], $l2, $l3, 1, $l5);
$l5 = $t6;
break 2;
} while (false);
f887(($l6 + 8) & 0xFFFFFFFF, $l4, $l5);
$l4 = 16;
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l6 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = $l6 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f756(unpack('V', $__hbM, $t7)[1], $l2, $l3, ord($__hbM[$t8]), unpack('V', $__hbM, $t9)[1]);
$l5 = $t10;
} while (false);
$t11 = $l0 + 4; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$__hbG0 = ($l6 + 16) & 0xFFFFFFFF;
}

function f887($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = (($l1 & 255) > 47);
if ($t0) { break 1; }
f2990(1068856, 43, ($l3 + 15) & 0xFFFFFFFF, 1068932, 1070836);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f888($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$l2 = 1;
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 === 113);
if ($t2) { break 1; }
$t3 = ($l0 !== 124);
if ($t3) { break 2; }
$l2 = 0;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
$t4 = $l1 + 12; $t5 = 23; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 8; $t7 = ($l1 + 7) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f2957(1049443, ($l1 + 8) & 0xFFFFFFFF, 1083632);
throw new \RuntimeException('wasm trap: unreachable');
}

