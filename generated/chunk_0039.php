<?php
namespace AstroValidation;
function f1388($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1398(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 28; $t2 = $l5; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
$t4 = $l4 + 24; $t5 = $l6; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$l7 = 1;
$l8 = 0;
do {
$t6 = $l1 + 552; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = f1001($l1);
$l8 = $t8;
} while (false);
f752(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t9 = f334($l1, 141);
$l9 = $t9;
$t10 = $l9;
if ($t10) { break 1; }
$t11 = f1385(($l4 + 24) & 0xFFFFFFFF);
$l7 = $t11;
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
$t12 = f1392(($l4 + 24) & 0xFFFFFFFF);
$t13 = $t12;
if ($t13) { break 1; }
f2604(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t14 = $l4 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l4 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f1383(unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1]);
$l10 = $t16;
$t17 = f1395(($l4 + 24) & 0xFFFFFFFF);
$l11 = $t17;
$t18 = $l1 + 221; if ($t18 + 1 > $__hbN) __oob($t18);
$l12 = ord($__hbM[$t18]);
$t19 = $l7;
if ($t19) { break 5; }
$t20 = $l11;
if ($t20) { break 2; }
break 5;
} while (false);
$t21 = f1395(($l4 + 24) & 0xFFFFFFFF);
$l10 = $t21;
$t22 = $l1 + 221; if ($t22 + 1 > $__hbN) __oob($t22);
$l12 = ord($__hbM[$t22]);
$t23 = $l7;
if ($t23) { break 3; }
$t24 = $l10;
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = $l1 + 221; $t26 = 1; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
break 3;
} while (false);
$t27 = $l1 + 221; $t28 = 1; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
} while (false);
$l10 = 1;
$t29 = $l9;
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = (($l9 | ($l10 ^ 1)) === 0);
if ($t30) { break 2; }
} while (false);
do {
$t31 = $l3;
if ($t31) { break 1; }
$t32 = $l7;
if ($t32) { break 3; }
} while (false);
f780($l1, 130);
break 3;
} while (false);
f781($l1, 130);
$t33 = $l1 + 292; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l1 + 548; $t35 = unpack('V', $__hbM, $t33)[1]; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
f283($l1, 130);
} while (false);
$t36 = $l1 + 548; if ($t36 + 4 > $__hbN) __oob($t36);
$l9 = unpack('V', $__hbM, $t36)[1];
$t37 = $l1 + 544; if ($t37 + 4 > $__hbN) __oob($t37);
$l1 = unpack('V', $__hbM, $t37)[1];
$t38 = $l4 + 40; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l4 + 56; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l4 + 32; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l4 + 48; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = f411($l1, $l2, $l9, $l6, $l5, $l8, ($l4 + 48) & 0xFFFFFFFF);
$l1 = $t44;
$t45 = $l0 + 6; $t46 = $l12; if ($t45 + 1 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255);
$t47 = $l0 + 5; $t48 = $l10; if ($t47 + 1 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255);
$t49 = $l0 + 4; $t50 = $l7; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$t51 = $l0; $t52 = $l1; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f1389($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 48; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 40; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 52; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 320) & 0xFFFFFFFF;
do {
do {
while (true) {
$t7 = $l1 + 288; if ($t7 + 8 > $__hbN) __oob($t7);
$l8 = unpack('P', $__hbM, $t7)[1];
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
$l5 = (((unpack('P', $__hbM, $t10)[1]) & 0xFFFFFFFF)) & 255;
$t11 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 5; } else { break 1; }
} while (false);
$t12 = ($l5 === 167);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 48; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3 + 40; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 8;
} while (false);
$t19 = f745($l1);
f286(($l3 + 40) & 0xFFFFFFFF, 0, $t19);
continue 5;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
$t20 = $l1 + 296; if ($t20 + 8 > $__hbN) __oob($t20);
$l6 = ((unpack('P', $__hbM, $t20)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t21 = ($l7 === 130);
if ($t21) { break 3; }
do {
$t22 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t22) { break 1; }
do {
$t23 = ($l7 === 96);
if ($t23) { break 1; }
do {
$t24 = ($l7 === 141);
if ($t24) { break 1; }
$t25 = $l3 + 48; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l3 + 40; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 9;
} while (false);
f337($l1);
f1391(($l3 + 56) & 0xFFFFFFFF, $l1, $l5, $l2);
$t31 = $l3 + 56; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = ((unpack('V', $__hbM, $t31)[1]) === 1);
if ($t32) { break 7; }
$t33 = $l3 + 60; if ($t33 + 4 > $__hbN) __oob($t33);
$l5 = ((unpack('V', $__hbM, $t33)[1]) + 8) & 0xFFFFFFFF;
f2577(($l3 + 32) & 0xFFFFFFFF, $l5);
$t34 = $l3 + 32; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l3 + 36; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l1 + 304; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l1 + 308; if ($t37 + 4 > $__hbN) __oob($t37);
f2784(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], unpack('V', $__hbM, $t36)[1], unpack('V', $__hbM, $t37)[1]);
$t38 = $l3 + 28; if ($t38 + 4 > $__hbN) __oob($t38);
$l6 = unpack('V', $__hbM, $t38)[1];
$t39 = $l3 + 76; $t40 = $l6; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 24; if ($t41 + 4 > $__hbN) __oob($t41);
$l7 = unpack('V', $__hbM, $t41)[1];
$t42 = $l3 + 72; $t43 = $l7; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 348; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l1 + 352; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = f2873(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__hbM, $t44)[1], unpack('V', $__hbM, $t45)[1]);
$t47 = $t46;
if ($t47) { break 7; }
f2577(($l3 + 16) & 0xFFFFFFFF, $l5);
$t48 = $l3 + 16; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l3 + 20; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = f1400(unpack('V', $__hbM, $t48)[1], unpack('V', $__hbM, $t49)[1], $l7, $l6);
f306($l4, $t50);
continue 6;
} while (false);
f1394(($l3 + 8) & 0xFFFFFFFF, $l1, $l5);
do {
$t51 = $l3 + 8; if ($t51 + 1 > $__hbN) __oob($t51);
$l5 = ord($__hbM[$t51]);
$t52 = ($l5 === 255);
if ($t52) { break 1; }
$t53 = $l3 + 12; if ($t53 + 4 > $__hbN) __oob($t53);
f286(($l3 + 40) & 0xFFFFFFFF, $l5, unpack('V', $__hbM, $t53)[1]);
continue 6;
} while (false);
$t54 = $l3 + 48; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l3 + 40; if ($t57 + 8 > $__hbN) __oob($t57);
$t58 = $l0; $t59 = unpack('P', $__hbM, $t57)[1]; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 7;
} while (false);
$t60 = $l1 + 304; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = $l1 + 288; if ($t61 + 8 > $__hbN) __oob($t61);
$l8 = unpack('P', $__hbM, $t61)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t62 = $l3 + 56; $t63 = ((unpack('V', $__hbM, $t60)[1]) + $l6) & 0xFFFFFFFF; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 60; $t65 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = f693(($l3 + 56) & 0xFFFFFFFF, 1071508);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = f755($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 1, $t68);
continue 5;
} while (false);
f1393($l3, $l1, $l5, 1);
$t69 = $l3 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
f286(($l3 + 40) & 0xFFFFFFFF, 1, unpack('V', $__hbM, $t69)[1]);
continue 4;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t70 = f334($l1, 102);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = f749($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 3, $t72);
continue 4;
} while (false);
$t73 = f750($l1, $l5);
f286(($l3 + 40) & 0xFFFFFFFF, 4, $t73);
continue 3;
} while (false);
$t74 = $l3 + 48; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
$t77 = $l3 + 40; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l0 + 28; $t81 = 4294967295; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 20; $t83 = $l8; if ($t82 + 8 > $__hbN) __oob($t82);
__st64($__hbM, $t82, $t83);
$t84 = $l0 + 16; $t85 = 1; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
break 4;
} while (false);
$t86 = f751($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 2, $t86);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l3 + 48; if ($t87 + 8 > $__hbN) __oob($t87);
$t88 = $l0 + 8; $t89 = unpack('P', $__hbM, $t87)[1]; if ($t88 + 8 > $__hbN) __oob($t88);
__st64($__hbM, $t88, $t89);
$t90 = $l3 + 40; if ($t90 + 8 > $__hbN) __oob($t90);
$t91 = $l0; $t92 = unpack('P', $__hbM, $t90)[1]; if ($t91 + 8 > $__hbN) __oob($t91);
__st64($__hbM, $t91, $t92);
$t93 = $l3 + 56; if ($t93 + 8 > $__hbN) __oob($t93);
$t94 = $l0 + 16; $t95 = unpack('P', $__hbM, $t93)[1]; if ($t94 + 8 > $__hbN) __oob($t94);
__st64($__hbM, $t94, $t95);
$t96 = $l3 + 64; if ($t96 + 8 > $__hbN) __oob($t96);
$t97 = $l0 + 24; $t98 = unpack('P', $__hbM, $t96)[1]; if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
} while (false);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
}

function f1390($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
do {
$t0 = $l2; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = $l2 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
break 4;
} while (false);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
break 3;
} while (false);
f2577(($l4 + 24) & 0xFFFFFFFF, $l2);
$t8 = $l4 + 24; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l4 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l1 + 304; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 308; if ($t11 + 4 > $__hbN) __oob($t11);
f2784(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1]);
$t12 = $l4 + 20; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = $l4 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
break 2;
} while (false);
f2577(($l4 + 40) & 0xFFFFFFFF, $l2);
$t14 = $l4 + 40; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l4 + 44; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1 + 304; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1 + 308; if ($t17 + 4 > $__hbN) __oob($t17);
f2784(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1], unpack('V', $__hbM, $t16)[1], unpack('V', $__hbM, $t17)[1]);
$t18 = $l4 + 36; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = unpack('V', $__hbM, $t18)[1];
$t19 = $l4 + 32; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
} while (false);
$t20 = $l4 + 52; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l5; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 84; $t25 = 14; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 80; $t27 = ($l4 + 48) & 0xFFFFFFFF; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
f743(($l4 + 56) & 0xFFFFFFFF, 1048579, ($l4 + 80) & 0xFFFFFFFF);
$t28 = $l1 + 548; if ($t28 + 4 > $__hbN) __oob($t28);
$l2 = unpack('V', $__hbM, $t28)[1];
$t29 = $l1 + 304; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l1 + 308; if ($t30 + 4 > $__hbN) __oob($t30);
f746(($l4 + 8) & 0xFFFFFFFF, $l2, unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1]);
do {
do {
do {
$t31 = $l4 + 8; if ($t31 + 4 > $__hbN) __oob($t31);
$l5 = unpack('V', $__hbM, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$t33 = $l4 + 12; if ($t33 + 4 > $__hbN) __oob($t33);
f2950(($l4 + 80) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, $l5, unpack('V', $__hbM, $t33)[1]);
f238(($l4 + 68) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t34 = $l4 + 68; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = ((unpack('V', $__hbM, $t34)[1]) !== 1);
if ($t35) { break 1; }
$t36 = $l1 + 48; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l4 + 72; if ($t37 + 4 > $__hbN) __oob($t37);
$l6 = ((unpack('V', $__hbM, $t37)[1]) + $l2) & 0xFFFFFFFF;
$t38 = $l1 + 56; $t39 = ((unpack('V', $__hbM, $t36)[1]) + $l6) & 0xFFFFFFFF; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = $l3;
if ($t40) { break 1; }
f761(($l4 + 80) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
f747(($l4 + 80) & 0xFFFFFFFF, $l1);
} while (false);
$t41 = $l4 + 88; if ($t41 + 8 > $__hbN) __oob($t41);
$l10 = unpack('P', $__hbM, $t41)[1];
$t42 = $l4 + 80; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l1 + 288; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l1 + 296; $t46 = $l10; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = ($l6 <= $l2);
if ($t47) { break 1; }
$t48 = $l1 + 304; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l1 + 308; if ($t49 + 4 > $__hbN) __oob($t49);
f2784($l4, $l2, $l6, unpack('V', $__hbM, $t48)[1], unpack('V', $__hbM, $t49)[1]);
$t50 = $l4 + 4; if ($t50 + 4 > $__hbN) __oob($t50);
$l3 = unpack('V', $__hbM, $t50)[1];
$t51 = $l4; if ($t51 + 4 > $__hbN) __oob($t51);
$l7 = unpack('V', $__hbM, $t51)[1];
do {
do {
$t52 = $l1 + 544; if ($t52 + 4 > $__hbN) __oob($t52);
$l8 = unpack('V', $__hbM, $t52)[1];
$t53 = $l8 + 8; if ($t53 + 4 > $__hbN) __oob($t53);
$l9 = unpack('V', $__hbM, $t53)[1];
$t54 = $l9 + 16; if ($t54 + 4 > $__hbN) __oob($t54);
$l5 = unpack('V', $__hbM, $t54)[1];
$t55 = ($l5 < 28);
if ($t55) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t56 = $l9; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = ($l5 < (unpack('V', $__hbM, $t56)[1]));
if ($t57) { break 1; }
$t58 = $l9 + 16; $t59 = $l5; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
break 2;
} while (false);
$t60 = f2853($l8, 4, 28);
$l5 = $t60;
$t61 = ($l5 === 0);
if ($t61) { break 4; }
} while (false);
$t62 = $l5 + 24; $t63 = 4294967295; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 20; $t65 = $l3; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l5 + 16; $t67 = $l7; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l5 + 12; $t69 = $l3; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 8; $t71 = $l7; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 4; $t73 = $l6; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5; $t75 = $l2; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 544; if ($t76 + 4 > $__hbN) __oob($t76);
f417($l0, unpack('V', $__hbM, $t76)[1], 0, $l5);
break 2;
} while (false);
$t77 = $l0 + 8; $t78 = 0; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0; $t80 = 4; if ($t79 + 8 > $__hbN) __oob($t79);
__st64($__hbM, $t79, $t80);
$t81 = $l1 + 544; if ($t81 + 4 > $__hbN) __oob($t81);
$t82 = $l0 + 12; $t83 = unpack('V', $__hbM, $t81)[1]; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
} while (false);
f26(($l4 + 56) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1391($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 130);
if ($t1) { break 1; }
f1398(($l4 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f756(unpack('V', $__hbM, $t5)[1], $l2, unpack('V', $__hbM, $t6)[1], $l6, $l5);
$t8 = $l0 + 4; $t9 = $t7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
break 2;
} while (false);
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t11 = $l0 + 12; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = 1;
} while (false);
$t18 = $l0; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1392($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f586(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], 1071443, 5);
$l1 = $t5;
} while (false);
return $l1;
}

function f1393($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__hbG0 - 240) & 0xFFFFFFFF;
$__hbG0 = $l4;
f337($l1);
f752(($l4 + 56) & 0xFFFFFFFF, $l1);
f2604(($l4 + 48) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
$t0 = $l4 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l4 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f753(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
$l5 = $t2;
do {
do {
do {
do {
$t3 = $l1 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
$t4 = ($l6 === 130);
if ($t4) { break 1; }
$t5 = ($l6 !== 141);
if ($t5) { break 2; }
f337($l1);
do {
$t6 = $l1 + 296; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 130);
if ($t7) { break 1; }
f337($l1);
} while (false);
$t8 = $l1 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l6 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5;
if ($t9) { break 3; }
f2786(($l4 + 40) & 0xFFFFFFFF, $l6);
$t10 = $l4 + 196; $t11 = 4294967295; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l4 + 188; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 180; $t15 = 4; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l4 + 172; $t17 = 0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 164; $t19 = 4; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l4 + 152; $t21 = 0; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 136; $t23 = 0; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 128; $t25 = 4; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l4 + 120; $t27 = 1; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l1 + 540; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l4 + 204; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 544; if ($t31 + 4 > $__hbN) __oob($t31);
$l5 = unpack('V', $__hbM, $t31)[1];
$t32 = $l4 + 192; $t33 = $l5; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 176; $t35 = $l5; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 140; $t37 = $l5; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 40; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l4 + 112; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = f754($l5, $l2, $l6, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t41;
$t42 = $l4 + 228; $t43 = -4294967290; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l4 + 224; $t45 = 1068720; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 220; $t47 = ($l2 + 7) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4 + 216; $t49 = ($l2 + 1) & 0xFFFFFFFF; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t50;
$t51 = $l1 + 544; if ($t51 + 4 > $__hbN) __oob($t51);
$l7 = unpack('V', $__hbM, $t51)[1];
$t52 = $l4 + 64; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l4 + 80; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l4 + 56; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l4 + 72; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = f411($l7, $l2, $l6, 0, $l3, 0, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t58;
$t59 = $l1 + 544; if ($t59 + 4 > $__hbN) __oob($t59);
$l1 = unpack('V', $__hbM, $t59)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 5, $l5);
$t60 = f405($l1, $l2, $l6, $l3, ($l4 + 72) & 0xFFFFFFFF, 0);
$l1 = $t60;
break 4;
} while (false);
f337($l1);
} while (false);
$t61 = $l1 + 548; if ($t61 + 4 > $__hbN) __oob($t61);
$l6 = unpack('V', $__hbM, $t61)[1];
$t62 = $l1 + 304; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = $l1 + 308; if ($t63 + 4 > $__hbN) __oob($t63);
f746(($l4 + 32) & 0xFFFFFFFF, $l6, unpack('V', $__hbM, $t62)[1], unpack('V', $__hbM, $t63)[1]);
do {
do {
$t64 = $l4 + 32; if ($t64 + 4 > $__hbN) __oob($t64);
$l7 = unpack('V', $__hbM, $t64)[1];
$t65 = ($l7 === 0);
if ($t65) { break 1; }
$t66 = $l4 + 36; if ($t66 + 4 > $__hbN) __oob($t66);
f396(($l4 + 24) & 0xFFFFFFFF, $l7, unpack('V', $__hbM, $t66)[1], 1068726, 8);
$t67 = $l4 + 24; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = (unpack('V', $__hbM, $t67)[1]) & 1;
if ($t68) { break 2; }
$t69 = $l1 + 548; if ($t69 + 4 > $__hbN) __oob($t69);
$l6 = unpack('V', $__hbM, $t69)[1];
} while (false);
f2786(($l4 + 8) & 0xFFFFFFFF, $l6);
$t70 = $l4 + 196; $t71 = 4294967295; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l4 + 188; $t73 = 0; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l4 + 180; $t75 = 4; if ($t74 + 8 > $__hbN) __oob($t74);
__st64($__hbM, $t74, $t75);
$t76 = $l4 + 172; $t77 = 0; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 164; $t79 = 4; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l4 + 152; $t81 = 0; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 136; $t83 = 0; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 128; $t85 = 4; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
$t86 = $l4 + 120; $t87 = 1; if ($t86 + 8 > $__hbN) __oob($t86);
__st64($__hbM, $t86, $t87);
$t88 = $l1 + 540; if ($t88 + 4 > $__hbN) __oob($t88);
$t89 = $l4 + 204; $t90 = unpack('V', $__hbM, $t88)[1]; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 544; if ($t91 + 4 > $__hbN) __oob($t91);
$l5 = unpack('V', $__hbM, $t91)[1];
$t92 = $l4 + 192; $t93 = $l5; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l4 + 176; $t95 = $l5; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 140; $t97 = $l5; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 8; if ($t98 + 8 > $__hbN) __oob($t98);
$t99 = $l4 + 112; $t100 = unpack('P', $__hbM, $t98)[1]; if ($t99 + 8 > $__hbN) __oob($t99);
__st64($__hbM, $t99, $t100);
$t101 = f754($l5, $l2, $l6, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t101;
$t102 = $l4 + 228; $t103 = -4294967290; if ($t102 + 8 > $__hbN) __oob($t102);
__st64($__hbM, $t102, $t103);
$t104 = $l4 + 224; $t105 = 1068720; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 220; $t107 = ($l2 + 7) & 0xFFFFFFFF; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4 + 216; $t109 = ($l2 + 1) & 0xFFFFFFFF; if ($t108 + 4 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255); $__hbM[$t108 + 1] = chr(($t109 >> 8) & 255); $__hbM[$t108 + 2] = chr(($t109 >> 16) & 255); $__hbM[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t110;
$t111 = $l1 + 544; if ($t111 + 4 > $__hbN) __oob($t111);
$l7 = unpack('V', $__hbM, $t111)[1];
$t112 = $l4 + 84; $t113 = $l7; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 80; $t115 = 0; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l4 + 72; $t117 = 4; if ($t116 + 8 > $__hbN) __oob($t116);
__st64($__hbM, $t116, $t117);
$t118 = f411($l7, $l2, $l6, 0, $l3, 0, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t118;
$t119 = $l1 + 544; if ($t119 + 4 > $__hbN) __oob($t119);
$l1 = unpack('V', $__hbM, $t119)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 5, $l5);
$t120 = f405($l1, $l2, $l6, $l3, ($l4 + 72) & 0xFFFFFFFF, 0);
$l1 = $t120;
break 3;
} while (false);
$t121 = $l1 + 48; if ($t121 + 4 > $__hbN) __oob($t121);
$t122 = $l4 + 28; if ($t122 + 4 > $__hbN) __oob($t122);
$l8 = ((unpack('V', $__hbM, $t122)[1]) + $l6) & 0xFFFFFFFF;
$t123 = $l1 + 56; $t124 = ((unpack('V', $__hbM, $t121)[1]) + $l8) & 0xFFFFFFFF; if ($t123 + 4 > $__hbN) __oob($t123);
$__hbM[$t123] = chr($t124 & 255); $__hbM[$t123 + 1] = chr(($t124 >> 8) & 255); $__hbM[$t123 + 2] = chr(($t124 >> 16) & 255); $__hbM[$t123 + 3] = chr(($t124 >> 24) & 255);
f747(($l4 + 112) & 0xFFFFFFFF, $l1);
$t125 = $l4 + 112; if ($t125 + 8 > $__hbN) __oob($t125);
$l11 = unpack('P', $__hbM, $t125)[1];
$t126 = $l4 + 120; if ($t126 + 8 > $__hbN) __oob($t126);
$t127 = $l1 + 296; $t128 = unpack('P', $__hbM, $t126)[1]; if ($t127 + 8 > $__hbN) __oob($t127);
__st64($__hbM, $t127, $t128);
$t129 = $l1 + 288; $t130 = $l11; if ($t129 + 8 > $__hbN) __oob($t129);
__st64($__hbM, $t129, $t130);
f337($l1);
f337($l1);
f337($l1);
do {
do {
$t131 = $l1 + 296; if ($t131 + 8 > $__hbN) __oob($t131);
$t132 = (((((unpack('P', $__hbM, $t131)[1]) & 0xFFFFFFFF)) & 255) === 130);
if ($t132) { break 1; }
$t133 = $l1 + 288; if ($t133 + 8 > $__hbN) __oob($t133);
$l7 = ((__shru64((unpack('P', $__hbM, $t133)[1]), 32)) & 0xFFFFFFFF);
break 2;
} while (false);
f337($l1);
$t134 = $l1 + 548; if ($t134 + 4 > $__hbN) __oob($t134);
$l7 = unpack('V', $__hbM, $t134)[1];
} while (false);
$t135 = $l1 + 48; if ($t135 + 4 > $__hbN) __oob($t135);
$t136 = $l1 + 56; $t137 = ((unpack('V', $__hbM, $t135)[1]) + $l7) & 0xFFFFFFFF; if ($t136 + 4 > $__hbN) __oob($t136);
$__hbM[$t136] = chr($t137 & 255); $__hbM[$t136 + 1] = chr(($t137 >> 8) & 255); $__hbM[$t136 + 2] = chr(($t137 >> 16) & 255); $__hbM[$t136 + 3] = chr(($t137 >> 24) & 255);
do {
do {
$t138 = $l3;
if ($t138) { break 1; }
f761(($l4 + 112) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
f747(($l4 + 112) & 0xFFFFFFFF, $l1);
} while (false);
$t139 = $l4 + 120; if ($t139 + 8 > $__hbN) __oob($t139);
$t140 = $l1 + 296; $t141 = unpack('P', $__hbM, $t139)[1]; if ($t140 + 8 > $__hbN) __oob($t140);
__st64($__hbM, $t140, $t141);
$t142 = $l4 + 112; if ($t142 + 8 > $__hbN) __oob($t142);
$t143 = $l1 + 288; $t144 = unpack('P', $__hbM, $t142)[1]; if ($t143 + 8 > $__hbN) __oob($t143);
__st64($__hbM, $t143, $t144);
do {
$t145 = $l5;
if ($t145) { break 1; }
$t146 = $l4 + 196; $t147 = 4294967295; if ($t146 + 8 > $__hbN) __oob($t146);
__st64($__hbM, $t146, $t147);
$t148 = $l4 + 188; $t149 = 0; if ($t148 + 4 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255); $__hbM[$t148 + 1] = chr(($t149 >> 8) & 255); $__hbM[$t148 + 2] = chr(($t149 >> 16) & 255); $__hbM[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l4 + 180; $t151 = 4; if ($t150 + 8 > $__hbN) __oob($t150);
__st64($__hbM, $t150, $t151);
$t152 = $l4 + 172; $t153 = 0; if ($t152 + 4 > $__hbN) __oob($t152);
$__hbM[$t152] = chr($t153 & 255); $__hbM[$t152 + 1] = chr(($t153 >> 8) & 255); $__hbM[$t152 + 2] = chr(($t153 >> 16) & 255); $__hbM[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l4 + 164; $t155 = 4; if ($t154 + 8 > $__hbN) __oob($t154);
__st64($__hbM, $t154, $t155);
$t156 = $l4 + 152; $t157 = 0; if ($t156 + 4 > $__hbN) __oob($t156);
$__hbM[$t156] = chr($t157 & 255); $__hbM[$t156 + 1] = chr(($t157 >> 8) & 255); $__hbM[$t156 + 2] = chr(($t157 >> 16) & 255); $__hbM[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l4 + 136; $t159 = 0; if ($t158 + 4 > $__hbN) __oob($t158);
$__hbM[$t158] = chr($t159 & 255); $__hbM[$t158 + 1] = chr(($t159 >> 8) & 255); $__hbM[$t158 + 2] = chr(($t159 >> 16) & 255); $__hbM[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l4 + 128; $t161 = 4; if ($t160 + 8 > $__hbN) __oob($t160);
__st64($__hbM, $t160, $t161);
$t162 = $l4 + 120; $t163 = 1; if ($t162 + 8 > $__hbN) __oob($t162);
__st64($__hbM, $t162, $t163);
$t164 = $l4 + 116; $t165 = $l8; if ($t164 + 4 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255); $__hbM[$t164 + 1] = chr(($t165 >> 8) & 255); $__hbM[$t164 + 2] = chr(($t165 >> 16) & 255); $__hbM[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l4 + 112; $t167 = $l6; if ($t166 + 4 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255); $__hbM[$t166 + 1] = chr(($t167 >> 8) & 255); $__hbM[$t166 + 2] = chr(($t167 >> 16) & 255); $__hbM[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l1 + 540; if ($t168 + 4 > $__hbN) __oob($t168);
$t169 = $l4 + 204; $t170 = unpack('V', $__hbM, $t168)[1]; if ($t169 + 4 > $__hbN) __oob($t169);
$__hbM[$t169] = chr($t170 & 255); $__hbM[$t169 + 1] = chr(($t170 >> 8) & 255); $__hbM[$t169 + 2] = chr(($t170 >> 16) & 255); $__hbM[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l1 + 544; if ($t171 + 4 > $__hbN) __oob($t171);
$l5 = unpack('V', $__hbM, $t171)[1];
$t172 = $l4 + 192; $t173 = $l5; if ($t172 + 4 > $__hbN) __oob($t172);
$__hbM[$t172] = chr($t173 & 255); $__hbM[$t172 + 1] = chr(($t173 >> 8) & 255); $__hbM[$t172 + 2] = chr(($t173 >> 16) & 255); $__hbM[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l4 + 176; $t175 = $l5; if ($t174 + 4 > $__hbN) __oob($t174);
$__hbM[$t174] = chr($t175 & 255); $__hbM[$t174 + 1] = chr(($t175 >> 8) & 255); $__hbM[$t174 + 2] = chr(($t175 >> 16) & 255); $__hbM[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l4 + 140; $t177 = $l5; if ($t176 + 4 > $__hbN) __oob($t176);
$__hbM[$t176] = chr($t177 & 255); $__hbM[$t176 + 1] = chr(($t177 >> 8) & 255); $__hbM[$t176 + 2] = chr(($t177 >> 16) & 255); $__hbM[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = f754($l5, $l2, $l7, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t178;
$t179 = $l4 + 84; $t180 = -4294967290; if ($t179 + 8 > $__hbN) __oob($t179);
__st64($__hbM, $t179, $t180);
$t181 = $l4 + 80; $t182 = 1068720; if ($t181 + 4 > $__hbN) __oob($t181);
$__hbM[$t181] = chr($t182 & 255); $__hbM[$t181 + 1] = chr(($t182 >> 8) & 255); $__hbM[$t181 + 2] = chr(($t182 >> 16) & 255); $__hbM[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l4 + 76; $t184 = ($l2 + 7) & 0xFFFFFFFF; if ($t183 + 4 > $__hbN) __oob($t183);
$__hbM[$t183] = chr($t184 & 255); $__hbM[$t183 + 1] = chr(($t184 >> 8) & 255); $__hbM[$t183 + 2] = chr(($t184 >> 16) & 255); $__hbM[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l4 + 72; $t186 = ($l2 + 1) & 0xFFFFFFFF; if ($t185 + 4 > $__hbN) __oob($t185);
$__hbM[$t185] = chr($t186 & 255); $__hbM[$t185 + 1] = chr(($t186 >> 8) & 255); $__hbM[$t185 + 2] = chr(($t186 >> 16) & 255); $__hbM[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = f425($l1, ($l4 + 72) & 0xFFFFFFFF);
$l3 = $t187;
$t188 = $l1 + 544; if ($t188 + 4 > $__hbN) __oob($t188);
$l9 = unpack('V', $__hbM, $t188)[1];
$t189 = $l4 + 64; if ($t189 + 8 > $__hbN) __oob($t189);
$t190 = $l4 + 224; $t191 = unpack('P', $__hbM, $t189)[1]; if ($t190 + 8 > $__hbN) __oob($t190);
__st64($__hbM, $t190, $t191);
$t192 = $l4 + 56; if ($t192 + 8 > $__hbN) __oob($t192);
$t193 = $l4 + 216; $t194 = unpack('P', $__hbM, $t192)[1]; if ($t193 + 8 > $__hbN) __oob($t193);
__st64($__hbM, $t193, $t194);
$t195 = f411($l9, $l2, $l6, 0, $l3, 0, ($l4 + 216) & 0xFFFFFFFF);
$l6 = $t195;
$t196 = $l4 + 228; $t197 = -4294967290; if ($t196 + 8 > $__hbN) __oob($t196);
__st64($__hbM, $t196, $t197);
$t198 = $l4 + 224; $t199 = 1068720; if ($t198 + 4 > $__hbN) __oob($t198);
$__hbM[$t198] = chr($t199 & 255); $__hbM[$t198 + 1] = chr(($t199 >> 8) & 255); $__hbM[$t198 + 2] = chr(($t199 >> 16) & 255); $__hbM[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l4 + 220; $t201 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t200 + 4 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255); $__hbM[$t200 + 1] = chr(($t201 >> 8) & 255); $__hbM[$t200 + 2] = chr(($t201 >> 16) & 255); $__hbM[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l4 + 216; $t203 = ($l8 + 2) & 0xFFFFFFFF; if ($t202 + 4 > $__hbN) __oob($t202);
$__hbM[$t202] = chr($t203 & 255); $__hbM[$t202 + 1] = chr(($t203 >> 8) & 255); $__hbM[$t202 + 2] = chr(($t203 >> 16) & 255); $__hbM[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l3 = $t204;
$t205 = $l1 + 544; if ($t205 + 4 > $__hbN) __oob($t205);
$t206 = f756(unpack('V', $__hbM, $t205)[1], $l8, $l7, 0, $l3);
$l3 = $t206;
$t207 = $l1 + 544; if ($t207 + 4 > $__hbN) __oob($t207);
$l1 = unpack('V', $__hbM, $t207)[1];
f417(($l4 + 96) & 0xFFFFFFFF, $l1, 5, $l5);
$t208 = f405($l1, $l2, $l7, $l6, ($l4 + 96) & 0xFFFFFFFF, $l3);
$l1 = $t208;
break 3;
} while (false);
$t209 = $l4 + 228; $t210 = -4294967290; if ($t209 + 8 > $__hbN) __oob($t209);
__st64($__hbM, $t209, $t210);
$t211 = $l4 + 224; $t212 = 1068720; if ($t211 + 4 > $__hbN) __oob($t211);
$__hbM[$t211] = chr($t212 & 255); $__hbM[$t211 + 1] = chr(($t212 >> 8) & 255); $__hbM[$t211 + 2] = chr(($t212 >> 16) & 255); $__hbM[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l4 + 220; $t214 = ($l2 + 7) & 0xFFFFFFFF; if ($t213 + 4 > $__hbN) __oob($t213);
$__hbM[$t213] = chr($t214 & 255); $__hbM[$t213 + 1] = chr(($t214 >> 8) & 255); $__hbM[$t213 + 2] = chr(($t214 >> 16) & 255); $__hbM[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l4 + 216; $t216 = ($l2 + 1) & 0xFFFFFFFF; if ($t215 + 4 > $__hbN) __oob($t215);
$__hbM[$t215] = chr($t216 & 255); $__hbM[$t215 + 1] = chr(($t216 >> 8) & 255); $__hbM[$t215 + 2] = chr(($t216 >> 16) & 255); $__hbM[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = f425($l1, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t217;
$t218 = $l1 + 544; if ($t218 + 4 > $__hbN) __oob($t218);
$l3 = unpack('V', $__hbM, $t218)[1];
$t219 = $l4 + 64; if ($t219 + 8 > $__hbN) __oob($t219);
$t220 = $l4 + 120; $t221 = unpack('P', $__hbM, $t219)[1]; if ($t220 + 8 > $__hbN) __oob($t220);
__st64($__hbM, $t220, $t221);
$t222 = $l4 + 56; if ($t222 + 8 > $__hbN) __oob($t222);
$t223 = $l4 + 112; $t224 = unpack('P', $__hbM, $t222)[1]; if ($t223 + 8 > $__hbN) __oob($t223);
__st64($__hbM, $t223, $t224);
$t225 = f411($l3, $l2, $l6, 0, $l5, 0, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t225;
$t226 = $l4 + 124; $t227 = -4294967290; if ($t226 + 8 > $__hbN) __oob($t226);
__st64($__hbM, $t226, $t227);
$t228 = $l4 + 120; $t229 = 1068720; if ($t228 + 4 > $__hbN) __oob($t228);
$__hbM[$t228] = chr($t229 & 255); $__hbM[$t228 + 1] = chr(($t229 >> 8) & 255); $__hbM[$t228 + 2] = chr(($t229 >> 16) & 255); $__hbM[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l4 + 116; $t231 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t230 + 4 > $__hbN) __oob($t230);
$__hbM[$t230] = chr($t231 & 255); $__hbM[$t230 + 1] = chr(($t231 >> 8) & 255); $__hbM[$t230 + 2] = chr(($t231 >> 16) & 255); $__hbM[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l4 + 112; $t233 = ($l8 + 2) & 0xFFFFFFFF; if ($t232 + 4 > $__hbN) __oob($t232);
$__hbM[$t232] = chr($t233 & 255); $__hbM[$t232 + 1] = chr(($t233 >> 8) & 255); $__hbM[$t232 + 2] = chr(($t233 >> 16) & 255); $__hbM[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = f425($l1, ($l4 + 112) & 0xFFFFFFFF);
$l3 = $t234;
$t235 = $l1 + 544; if ($t235 + 4 > $__hbN) __oob($t235);
$t236 = f756(unpack('V', $__hbM, $t235)[1], $l8, $l7, 0, $l3);
$l3 = $t236;
$t237 = $l1 + 304; if ($t237 + 4 > $__hbN) __oob($t237);
$t238 = $l1 + 308; if ($t238 + 4 > $__hbN) __oob($t238);
f757(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t237)[1], unpack('V', $__hbM, $t238)[1], $l6, $l8, 1071448);
$t239 = $l1 + 544; if ($t239 + 4 > $__hbN) __oob($t239);
$t240 = $l4 + 16; if ($t240 + 4 > $__hbN) __oob($t240);
$l9 = unpack('V', $__hbM, $t240)[1];
$t241 = $l4 + 20; if ($t241 + 4 > $__hbN) __oob($t241);
$l10 = unpack('V', $__hbM, $t241)[1];
$t242 = f404(unpack('V', $__hbM, $t239)[1], $l6, $l8, $l9, $l10, $l9, $l10);
$l6 = $t242;
$t243 = $l1 + 544; if ($t243 + 4 > $__hbN) __oob($t243);
$l1 = unpack('V', $__hbM, $t243)[1];
f417(($l4 + 72) & 0xFFFFFFFF, $l1, 0, $l6);
$t244 = f405($l1, $l2, $l7, $l5, ($l4 + 72) & 0xFFFFFFFF, $l3);
$l1 = $t244;
break 2;
} while (false);
$t245 = $l4 + 124; $t246 = -4294967290; if ($t245 + 8 > $__hbN) __oob($t245);
__st64($__hbM, $t245, $t246);
$t247 = $l4 + 120; $t248 = 1068720; if ($t247 + 4 > $__hbN) __oob($t247);
$__hbM[$t247] = chr($t248 & 255); $__hbM[$t247 + 1] = chr(($t248 >> 8) & 255); $__hbM[$t247 + 2] = chr(($t248 >> 16) & 255); $__hbM[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l4 + 116; $t250 = ($l2 + 7) & 0xFFFFFFFF; if ($t249 + 4 > $__hbN) __oob($t249);
$__hbM[$t249] = chr($t250 & 255); $__hbM[$t249 + 1] = chr(($t250 >> 8) & 255); $__hbM[$t249 + 2] = chr(($t250 >> 16) & 255); $__hbM[$t249 + 3] = chr(($t250 >> 24) & 255);
$t251 = $l4 + 112; $t252 = ($l2 + 1) & 0xFFFFFFFF; if ($t251 + 4 > $__hbN) __oob($t251);
$__hbM[$t251] = chr($t252 & 255); $__hbM[$t251 + 1] = chr(($t252 >> 8) & 255); $__hbM[$t251 + 2] = chr(($t252 >> 16) & 255); $__hbM[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = f425($l1, ($l4 + 112) & 0xFFFFFFFF);
$l5 = $t253;
$t254 = $l1 + 544; if ($t254 + 4 > $__hbN) __oob($t254);
$l3 = unpack('V', $__hbM, $t254)[1];
$t255 = $l4 + 64; if ($t255 + 8 > $__hbN) __oob($t255);
$t256 = $l4 + 224; $t257 = unpack('P', $__hbM, $t255)[1]; if ($t256 + 8 > $__hbN) __oob($t256);
__st64($__hbM, $t256, $t257);
$t258 = $l4 + 56; if ($t258 + 8 > $__hbN) __oob($t258);
$t259 = $l4 + 216; $t260 = unpack('P', $__hbM, $t258)[1]; if ($t259 + 8 > $__hbN) __oob($t259);
__st64($__hbM, $t259, $t260);
$t261 = f411($l3, $l2, $l6, 0, $l5, 0, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t261;
$t262 = $l1 + 544; if ($t262 + 4 > $__hbN) __oob($t262);
$l1 = unpack('V', $__hbM, $t262)[1];
$t263 = $l4 + 228; $t264 = $l1; if ($t263 + 4 > $__hbN) __oob($t263);
$__hbM[$t263] = chr($t264 & 255); $__hbM[$t263 + 1] = chr(($t264 >> 8) & 255); $__hbM[$t263 + 2] = chr(($t264 >> 16) & 255); $__hbM[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l4 + 224; $t266 = 0; if ($t265 + 4 > $__hbN) __oob($t265);
$__hbM[$t265] = chr($t266 & 255); $__hbM[$t265 + 1] = chr(($t266 >> 8) & 255); $__hbM[$t265 + 2] = chr(($t266 >> 16) & 255); $__hbM[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l4 + 216; $t268 = 4; if ($t267 + 8 > $__hbN) __oob($t267);
__st64($__hbM, $t267, $t268);
$t269 = f405($l1, $l2, $l6, $l5, ($l4 + 216) & 0xFFFFFFFF, 0);
$l1 = $t269;
} while (false);
$t270 = $l0 + 4; $t271 = $l1; if ($t270 + 4 > $__hbN) __oob($t270);
$__hbM[$t270] = chr($t271 & 255); $__hbM[$t270 + 1] = chr(($t271 >> 8) & 255); $__hbM[$t270 + 2] = chr(($t271 >> 16) & 255); $__hbM[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l0; $t273 = 1; if ($t272 + 1 > $__hbN) __oob($t272);
$__hbM[$t272] = chr($t273 & 255);
$__hbG0 = ($l4 + 240) & 0xFFFFFFFF;
}

function f1394($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 548; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 304; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 308; if ($t2 + 4 > $__hbN) __oob($t2);
f746(($l3 + 24) & 0xFFFFFFFF, $l4, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$l5 = 255;
$l6 = 0;
do {
$t3 = $l3 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = $l3 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = f2825($l7, $l8, 1068412, 3);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
f522(($l3 + 16) & 0xFFFFFFFF, $l7, $l8, 3, 1071464);
$t8 = $l3 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l3 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
f396(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1], 1068432, 3);
$t10 = $l3 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = ((unpack('V', $__hbM, $t12)[1]) + 3) & 0xFFFFFFFF;
f757($l3, $l7, $l8, 3, $l5, 1071480);
$t13 = $l1 + 544; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = ((($l4 + $l5) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$t14 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l3 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f406(unpack('V', $__hbM, $t13)[1], $l2, $l5, unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1]);
$l6 = $t16;
$t17 = $l1 + 48; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1 + 56; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l5) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f747(($l3 + 32) & 0xFFFFFFFF, $l1);
$t20 = $l3 + 32; if ($t20 + 8 > $__hbN) __oob($t20);
$l9 = unpack('P', $__hbM, $t20)[1];
$t21 = $l3 + 40; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l9; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$l5 = 7;
} while (false);
$t26 = $l0 + 4; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l5; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1395($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]) + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l1 + 8; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = f693(($l1 + 8) & 0xFFFFFFFF, 1071500);
$l2 = $t6;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1396($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__hbG0 - 160) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346(($l1 + 16) & 0xFFFFFFFF, $l0);
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l0);
do {
do {
$t1 = $l0 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((((((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l10 = unpack('P', $__hbM, $t3)[1];
f775(($l1 + 8) & 0xFFFFFFFF, $l0);
$t4 = $l1 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
f337($l0);
$t6 = $l0 + 296; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 132);
if ($t7) { break 1; }
$t8 = $l0 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
f337($l0);
$t9 = $l0 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
$t10 = $l1 + 112; $t11 = 4294967295; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 108; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 104; $t15 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 100; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l7 = ($l10 & 0xFFFFFFFF);
$t18 = $l1 + 96; $t19 = $l7; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = f425($l0, ($l1 + 96) & 0xFFFFFFFF);
$l8 = $t20;
$t21 = f413($l4, $l3);
$l9 = $t21;
$t22 = $l1 + 136; $t23 = 4294967295; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l1 + 132; $t25 = $l9; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 128; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 124; $t29 = $l4; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 120; $t31 = $l5; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 116; $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = f426($l0, ($l1 + 116) & 0xFFFFFFFF);
$l3 = $t34;
$t35 = $l0 + 544; if ($t35 + 4 > $__hbN) __oob($t35);
$l4 = unpack('V', $__hbM, $t35)[1];
$t36 = $l1 + 144; $t37 = 7; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l1 + 148; $t39 = $l3; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = f821($l4, $l2, $l6, ($l1 + 144) & 0xFFFFFFFF);
$l3 = $t40;
$t41 = $l0 + 544; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = f814(unpack('V', $__hbM, $t41)[1], $l2, $l6, 0, $l8, 1, $l3);
$l0 = $t42;
f376(($l1 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f348($l0, ($l1 + 16) & 0xFFFFFFFF);
$l0 = 0;
} while (false);
$__hbG0 = ($l1 + 160) & 0xFFFFFFFF;
return $l0;
}

function f1397($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l0);
$t1 = $l0 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
f830(($l1 + 16) & 0xFFFFFFFF, $l0);
$t2 = $l0 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 16; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = ord($__hbM[$t4]);
f283($l0, 132);
$l4 = (($l4 > $l3)) ? $l4 : $l3;
$t5 = $l0 + 304; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 308; if ($t6 + 4 > $__hbN) __oob($t6);
f2784(($l1 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
f2817($l1, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$l9 = unpack('P', $__hbM, $t9)[1];
$t10 = $l1 + 44; $t11 = 4294967295; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 36; $t13 = $l9; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 32; $t15 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 28; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = f425($l0, ($l1 + 28) & 0xFFFFFFFF);
$l7 = $t18;
$t19 = $l0 + 544; if ($t19 + 4 > $__hbN) __oob($t19);
$l8 = unpack('V', $__hbM, $t19)[1];
f1367(($l1 + 48) & 0xFFFFFFFF, $l6, $l5);
$t20 = f821($l8, $l3, $l4, ($l1 + 48) & 0xFFFFFFFF);
$l3 = $t20;
$t21 = $l0 + 544; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 548; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = f814(unpack('V', $__hbM, $t21)[1], $l2, unpack('V', $__hbM, $t22)[1], 0, $l7, 1, $l3);
$l0 = $t23;
$__hbG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0;
}

function f1398($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f1360(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 101);
if ($t2) { break 1; }
$t3 = $l1 + 312; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = unpack('V', $__hbM, $t3)[1];
if ($t4) { break 2; }
$t5 = $l2 + 40; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 24; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 20; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 3; }
do {
$t12 = $l4; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (((((ord($__hbM[$t12])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t13) { break 1; }
$t14 = f400($l4, $l3, 45);
$t15 = ($t14 === 0);
if ($t15) { break 5; }
} while (false);
do {
$t16 = f693(($l2 + 20) & 0xFFFFFFFF, 1071292);
$t17 = $t16;
if ($t17) { break 1; }
$l5 = 0;
$t18 = f425($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t18;
break 6;
} while (false);
$l5 = 4;
$t19 = $l1 + 544; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l2 + 28; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l2 + 32; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = f819(unpack('V', $__hbM, $t19)[1], unpack('V', $__hbM, $t20)[1], unpack('V', $__hbM, $t21)[1]);
$l1 = $t22;
break 5;
} while (false);
$l5 = 3;
$t23 = f1362($l1, ($l6 & 0xFFFFFFFF), ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t23;
break 4;
} while (false);
$t24 = $l1 + 544; if ($t24 + 4 > $__hbN) __oob($t24);
f2596(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t24)[1]);
$t25 = $l2 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
$t26 = $l2 + 8; if ($t26 + 1 > $__hbN) __oob($t26);
$l5 = ord($__hbM[$t26]);
break 3;
} while (false);
f2967(0, 0, 1071516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t27 = $l1 + 544; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l2 + 28; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l2 + 32; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = f412(unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], $l4, $l3);
$l1 = $t30;
} while (false);
$t31 = $l0; $t32 = $l5; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1399($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = ($l3 <= $l2);
if ($t0) { break 1; }
$t1 = $l0 + 304; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 308; if ($t2 + 4 > $__hbN) __oob($t2);
f2784($l4, $l2, $l3, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 12; $t6 = ($l5 + $l6) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = f687(($l4 + 8) & 0xFFFFFFFF);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = $l0 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f404(unpack('V', $__hbM, $t11)[1], $l2, $l3, $l5, $l6, $l5, $l6);
f286($l1, 0, $t12);
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1400($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 20; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 16; $t7 = ($l4 + 8) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 24) & 0xFFFFFFFF, 1063555, ($l4 + 16) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 24) & 0xFFFFFFFF);
$l3 = $t8;
f391(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1077689, 23);
$t9 = f437($l3, ($l4 + 24) & 0xFFFFFFFF);
$l3 = $t9;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

