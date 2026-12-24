<?php
namespace AstroValidation;
function f1071($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
f283($l1, 103);
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = f334($l1, 66);
$t2 = $t1;
if ($t2) { break 1; }
f1236(($l5 + 8) & 0xFFFFFFFF, $l1, $l6);
$t3 = $l5 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l8 = ord($__hbM[$t4]);
break 2;
} while (false);
f283($l1, 110);
f380(($l5 + 16) & 0xFFFFFFFF, $l1);
f283($l1, 133);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l9 = unpack('V', $__hbM, $t6)[1];
$t7 = $l9 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l10 = unpack('V', $__hbM, $t7)[1];
$t8 = $l10 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l7 < 44);
if ($t9) { break 1; }
$l7 = (($l7 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t10 = $l10; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l7 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l10 + 16; $t13 = $l7; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l9, 4, 44);
$l7 = $t14;
$t15 = ($l7 === 0);
if ($t15) { break 3; }
} while (false);
$t16 = $l7 + 4; $t17 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7; $t19 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 16; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l7 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 24; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l7 + 16; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l5 + 32; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l7 + 24; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l5 + 40; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l7 + 32; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l7 + 40; $t33 = 4294967295; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l8 = 0;
} while (false);
f807($l1);
$t34 = $l1 + 548; if ($t34 + 4 > $__hbN) __oob($t34);
$l10 = unpack('V', $__hbM, $t34)[1];
do {
$t35 = $l1 + 552; if ($t35 + 1 > $__hbN) __oob($t35);
$t36 = ord($__hbM[$t35]);
if ($t36) { break 1; }
$t37 = f1241($l4, $l10);
f306(($l1 + 320) & 0xFFFFFFFF, $t37);
} while (false);
do {
do {
$t38 = $l1 + 544; if ($t38 + 4 > $__hbN) __oob($t38);
$l9 = unpack('V', $__hbM, $t38)[1];
$t39 = $l9 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l6 = unpack('V', $__hbM, $t39)[1];
$t40 = $l6 + 16; if ($t40 + 4 > $__hbN) __oob($t40);
$l1 = unpack('V', $__hbM, $t40)[1];
$t41 = ($l1 < 52);
if ($t41) { break 1; }
$l1 = (($l1 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t42 = $l6; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = ($l1 < (unpack('V', $__hbM, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l6 + 16; $t45 = $l1; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l9, 4, 52);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l1 + 4; $t49 = $l10; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1; $t51 = $l4; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 48; $t53 = $l2; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$t54 = $l1 + 44; $t55 = 4294967295; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 40; $t57 = $l7; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 36; $t59 = $l8; if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l3; if ($t60 + 8 > $__hbN) __oob($t60);
$t61 = $l1 + 8; $t62 = unpack('P', $__hbM, $t60)[1]; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
$t63 = $l3 + 8; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l1 + 16; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$t66 = $l3 + 16; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l1 + 24; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l3 + 24; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l1 + 32; $t71 = unpack('V', $__hbM, $t69)[1]; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0 + 4; $t73 = $l1; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = 40; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1072($l0, $l1) {
$t0 = f509(1080977, 5, 1080982, 53);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1073($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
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
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = $l5 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l6 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l7 < 8);
if ($t5) { break 1; }
$l7 = (($l7 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t6 = $l6; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l7 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l6 + 16; $t9 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l5, 4, 8);
$l7 = $t10;
$t11 = ($l7 === 0);
if ($t11) { break 5; }
} while (false);
$t12 = $l4 + 44; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 36; $t15 = 4294967296; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l4 + 32; $t17 = $l7; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 544; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l2 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = f829(unpack('V', $__hbM, $t18)[1], $l5, $l7, $l2);
f286(($l4 + 32) & 0xFFFFFFFF, 1, $t21);
$t22 = f334($l1, 100);
$t23 = $t22;
if ($t23) { break 2; }
break 8;
} while (false);
$t24 = $l4 + 44; $t25 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 40; $t27 = 0; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 32; $t29 = 4; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l1 + 296; if ($t30 + 1 > $__hbN) __oob($t30);
$l2 = ord($__hbM[$t30]);
$t31 = ($l2 === 109);
if ($t31) { break 2; }
$t32 = ($l2 !== 143);
if ($t32) { break 8; }
f1085(($l4 + 8) & 0xFFFFFFFF, $l1);
$t33 = $l4 + 12; if ($t33 + 4 > $__hbN) __oob($t33);
f286(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__hbM, $t33)[1]);
break 8;
} while (false);
do {
do {
$t34 = $l1 + 296; if ($t34 + 1 > $__hbN) __oob($t34);
$l2 = ord($__hbM[$t34]);
$t35 = ($l2 === 109);
if ($t35) { break 1; }
$t36 = ($l2 === 143);
if ($t36) { break 2; }
f242($l0, $l1);
break 12;
} while (false);
$t37 = ($l3 === 0);
if ($t37) { break 6; }
$t38 = $l1 + 552; if ($t38 + 1 > $__hbN) __oob($t38);
$t39 = (ord($__hbM[$t38])) & 1;
if ($t39) { break 4; }
break 6;
} while (false);
$t40 = ($l3 === 0);
if ($t40) { break 4; }
$t41 = $l1 + 552; if ($t41 + 1 > $__hbN) __oob($t41);
$t42 = (((ord($__hbM[$t41])) & 1) === 0);
if ($t42) { break 4; }
$t43 = f1090($l5, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t43);
break 4;
} while (false);
f1057(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
f718(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
break 6;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = f1090($l5, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
break 2;
} while (false);
f1085(($l4 + 24) & 0xFFFFFFFF, $l1);
$t45 = $l4 + 28; if ($t45 + 4 > $__hbN) __oob($t45);
f286(($l4 + 32) & 0xFFFFFFFF, 2, unpack('V', $__hbM, $t45)[1]);
break 2;
} while (false);
f1057(($l4 + 48) & 0xFFFFFFFF, $l1, $l3);
f718(($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t46 = $l1 + 552; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) !== 1);
if ($t47) { break 1; }
$t48 = $l3;
if ($t48) { break 1; }
$t49 = $l4 + 36; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = ((unpack('V', $__hbM, $t49)[1]) !== 1);
if ($t50) { break 1; }
f2604(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t51 = $l4 + 20; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = ((unpack('V', $__hbM, $t51)[1]) === 0);
if ($t52) { break 2; }
$t53 = $l4 + 16; if ($t53 + 4 > $__hbN) __oob($t53);
f2555(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__hbM, $t53)[1]);
do {
$t54 = $l4 + 56; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = ((unpack('V', $__hbM, $t54)[1]) !== 4);
if ($t55) { break 1; }
$t56 = $l4 + 52; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = (unpack('V', $__hbM, $t56)[1]); if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = ((unpack('V', $__hbM, $t57)[1]) === 1701869940);
if ($t58) { break 4; }
} while (false);
f541(($l4 + 48) & 0xFFFFFFFF);
} while (false);
f283($l1, 40);
$t59 = $l4 + 40; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l0 + 8; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l4 + 32; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
break 3;
} while (false);
f2967(0, 0, 1069412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f541(($l4 + 48) & 0xFFFFFFFF);
$t65 = $l4 + 40; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
$t68 = $l4 + 32; if ($t68 + 8 > $__hbN) __oob($t68);
$t69 = $l0; $t70 = unpack('P', $__hbM, $t68)[1]; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f1074($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 28; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 2);
if ($t1) { break 1; }
do {
do {
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l2 < 32);
if ($t4) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t5 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l2 < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l3 + 16; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l1, 4, 32);
$l2 = $t9;
$t10 = ($l2 === 0);
if ($t10) { break 3; }
} while (false);
$t11 = $l0 + 24; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l2 + 24; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0 + 16; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l2 + 16; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0 + 8; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l2 + 8; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l2; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
} while (false);
$s0 = $l2;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1075($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 160);
if ($t1) { break 1; }
f380($l2, $l1);
do {
do {
$t2 = $l2 + 28; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ord($__hbM[$t2]);
if ($t3) { break 1; }
$t4 = f2543($l2);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = f1076(unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t8);
} while (false);
$t9 = $l2 + 24; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l2 + 16; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 20; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l2 + 8; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0; $t22 = 2; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
break 2;
} while (false);
f864(($l0 + 4) & 0xFFFFFFFF, $l1);
$t23 = $l0; $t24 = 0; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1076($l0, $l1) {
$t0 = f447(1075258, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1077($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 552; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 72);
if ($t3) { break 1; }
f764($l1, $l0);
do {
$t4 = $l1 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l3 = ord($__hbM[$t4]);
$t5 = ($l3 === 4);
if ($t5) { break 1; }
$t6 = ($l3 === 109);
if ($t6) { break 1; }
$t7 = ($l3 === 143);
if ($t7) { break 1; }
$t8 = (((($l3 + 4294967257) & 0xFFFFFFFF) & 255) > 40);
if ($t8) { break 2; }
$t9 = ($l3 !== 40);
if ($t9) { break 1; }
$t10 = f354($l0);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
f337($l0);
$l2 = 1;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1078($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = 4;
do {
$t0 = ((($l1 + 4294967284) & 0xFFFFFFFF) < 4294967286);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((((ord($__hbM[$t1])) + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t2) { break 1; }
do {
$t3 = f586($l0, $l1, 1069676, 2);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$s0 = 50;
return $s0;
} while (false);
do {
$t5 = f586($l0, $l1, 1069678, 2);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$s0 = 15;
return $s0;
} while (false);
do {
$t7 = f586($l0, $l1, 1069680, 2);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$s0 = 23;
return $s0;
} while (false);
do {
$t9 = f586($l0, $l1, 1069682, 2);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$s0 = 25;
return $s0;
} while (false);
do {
$t11 = f586($l0, $l1, 1068388, 2);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$s0 = 59;
return $s0;
} while (false);
do {
$t13 = f586($l0, $l1, 1069684, 2);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$s0 = 43;
return $s0;
} while (false);
do {
$t15 = f586($l0, $l1, 1069686, 3);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$s0 = 53;
return $s0;
} while (false);
do {
$t17 = f586($l0, $l1, 1069689, 3);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$s0 = 21;
return $s0;
} while (false);
do {
$t19 = f586($l0, $l1, 1069692, 3);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$s0 = 41;
return $s0;
} while (false);
do {
$t21 = f586($l0, $l1, 1069695, 3);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$s0 = 82;
return $s0;
} while (false);
do {
$t23 = f586($l0, $l1, 1069698, 3);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$s0 = 27;
return $s0;
} while (false);
do {
$t25 = f586($l0, $l1, 1069701, 3);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$s0 = 64;
return $s0;
} while (false);
do {
$t27 = f586($l0, $l1, 1069704, 3);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$s0 = 44;
return $s0;
} while (false);
do {
$t29 = f586($l0, $l1, 1069707, 3);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$s0 = 33;
return $s0;
} while (false);
do {
$t31 = f586($l0, $l1, 1069710, 3);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$s0 = 35;
return $s0;
} while (false);
do {
$t33 = f586($l0, $l1, 1069713, 4);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$s0 = 7;
return $s0;
} while (false);
do {
$t35 = f586($l0, $l1, 1069717, 4);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$s0 = 16;
return $s0;
} while (false);
do {
$t37 = f586($l0, $l1, 1069721, 4);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$s0 = 17;
return $s0;
} while (false);
do {
$t39 = f586($l0, $l1, 1069725, 4);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$s0 = 40;
return $s0;
} while (false);
do {
$t41 = f586($l0, $l1, 1069729, 4);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$s0 = 42;
return $s0;
} while (false);
do {
$t43 = f586($l0, $l1, 1069733, 4);
$t44 = ($t43 === 0);
if ($t44) { break 1; }
$s0 = 91;
return $s0;
} while (false);
do {
$t45 = f586($l0, $l1, 1069624, 4);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
$s0 = 31;
return $s0;
} while (false);
do {
$t47 = f586($l0, $l1, 1069737, 4);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$s0 = 89;
return $s0;
} while (false);
do {
$t49 = f586($l0, $l1, 1069428, 4);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$s0 = 72;
return $s0;
} while (false);
do {
$t51 = f586($l0, $l1, 1069741, 4);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$s0 = 36;
return $s0;
} while (false);
do {
$t53 = f586($l0, $l1, 1069745, 4);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$s0 = 38;
return $s0;
} while (false);
$l2 = 5;
do {
$t55 = f586($l0, $l1, 1069749, 5);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$s0 = 39;
return $s0;
} while (false);
$t57 = f586($l0, $l1, 1069176, 5);
$t58 = $t57;
if ($t58) { break 1; }
do {
$t59 = f586($l0, $l1, 1069754, 5);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$s0 = 6;
return $s0;
} while (false);
do {
$t61 = f586($l0, $l1, 1069759, 5);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$s0 = 8;
return $s0;
} while (false);
do {
$t63 = f586($l0, $l1, 1069764, 5);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$s0 = 9;
return $s0;
} while (false);
do {
$t65 = f586($l0, $l1, 1069769, 5);
$t66 = ($t65 === 0);
if ($t66) { break 1; }
$s0 = 10;
return $s0;
} while (false);
do {
$t67 = f586($l0, $l1, 1069774, 5);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
$s0 = 90;
return $s0;
} while (false);
do {
$t69 = f586($l0, $l1, 1069779, 5);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$s0 = 57;
return $s0;
} while (false);
do {
$t71 = f586($l0, $l1, 1069784, 5);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$s0 = 60;
return $s0;
} while (false);
do {
$t73 = f586($l0, $l1, 1069789, 5);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$s0 = 63;
return $s0;
} while (false);
do {
$t75 = f586($l0, $l1, 1069794, 5);
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$s0 = 29;
return $s0;
} while (false);
do {
$t77 = f586($l0, $l1, 1069448, 5);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
$s0 = 32;
return $s0;
} while (false);
do {
$t79 = f586($l0, $l1, 1069799, 5);
$t80 = ($t79 === 0);
if ($t80) { break 1; }
$s0 = 75;
return $s0;
} while (false);
do {
$t81 = f586($l0, $l1, 1069804, 5);
$t82 = ($t81 === 0);
if ($t82) { break 1; }
$s0 = 37;
return $s0;
} while (false);
do {
$t83 = f586($l0, $l1, 1069181, 5);
$t84 = ($t83 === 0);
if ($t84) { break 1; }
$s0 = 88;
return $s0;
} while (false);
do {
$t85 = f586($l0, $l1, 1069809, 5);
$t86 = ($t85 === 0);
if ($t86) { break 1; }
$s0 = 48;
return $s0;
} while (false);
do {
$t87 = f586($l0, $l1, 1069814, 6);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$s0 = 52;
return $s0;
} while (false);
do {
$t89 = f586($l0, $l1, 1069820, 6);
$t90 = ($t89 === 0);
if ($t90) { break 1; }
$s0 = 78;
return $s0;
} while (false);
do {
$t91 = f586($l0, $l1, 1069826, 6);
$t92 = ($t91 === 0);
if ($t92) { break 1; }
$s0 = 14;
return $s0;
} while (false);
do {
$t93 = f586($l0, $l1, 1069832, 6);
$t94 = ($t93 === 0);
if ($t94) { break 1; }
$s0 = 18;
return $s0;
} while (false);
do {
$t95 = f586($l0, $l1, 1069838, 6);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
$s0 = 77;
return $s0;
} while (false);
do {
$t97 = f586($l0, $l1, 1069844, 6);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
$s0 = 24;
return $s0;
} while (false);
do {
$t99 = f586($l0, $l1, 1069850, 6);
$t100 = ($t99 === 0);
if ($t100) { break 1; }
$s0 = 61;
return $s0;
} while (false);
do {
$t101 = f586($l0, $l1, 1069856, 6);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$s0 = 67;
return $s0;
} while (false);
do {
$t103 = f586($l0, $l1, 1069862, 6);
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$s0 = 68;
return $s0;
} while (false);
do {
$t105 = f586($l0, $l1, 1069868, 6);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
$s0 = 86;
return $s0;
} while (false);
do {
$t107 = f586($l0, $l1, 1069874, 6);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
$s0 = 28;
return $s0;
} while (false);
do {
$t109 = f586($l0, $l1, 1069880, 6);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$s0 = 87;
return $s0;
} while (false);
do {
$t111 = f586($l0, $l1, 1069886, 6);
$t112 = ($t111 === 0);
if ($t112) { break 1; }
$s0 = 70;
return $s0;
} while (false);
do {
$t113 = f586($l0, $l1, 1069892, 6);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
$s0 = 30;
return $s0;
} while (false);
do {
$t115 = f586($l0, $l1, 1069898, 6);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$s0 = 71;
return $s0;
} while (false);
do {
$t117 = f586($l0, $l1, 1069904, 6);
$t118 = ($t117 === 0);
if ($t118) { break 1; }
$s0 = 45;
return $s0;
} while (false);
do {
$t119 = f586($l0, $l1, 1069910, 6);
$t120 = ($t119 === 0);
if ($t120) { break 1; }
$s0 = 34;
return $s0;
} while (false);
do {
$t121 = f586($l0, $l1, 1069916, 6);
$t122 = ($t121 === 0);
if ($t122) { break 1; }
$s0 = 74;
return $s0;
} while (false);
do {
$t123 = f586($l0, $l1, 1069922, 6);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$s0 = 47;
return $s0;
} while (false);
do {
$t125 = f586($l0, $l1, 1069928, 7);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
$s0 = 51;
return $s0;
} while (false);
do {
$t127 = f586($l0, $l1, 1069935, 7);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$s0 = 54;
return $s0;
} while (false);
do {
$t129 = f586($l0, $l1, 1069942, 7);
$t130 = ($t129 === 0);
if ($t130) { break 1; }
$s0 = 56;
return $s0;
} while (false);
do {
$t131 = f586($l0, $l1, 1069949, 7);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$s0 = 13;
return $s0;
} while (false);
do {
$t133 = f586($l0, $l1, 1069956, 7);
$t134 = ($t133 === 0);
if ($t134) { break 1; }
$s0 = 19;
return $s0;
} while (false);
do {
$t135 = f586($l0, $l1, 1069963, 7);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
$s0 = 20;
return $s0;
} while (false);
do {
$t137 = f586($l0, $l1, 1069970, 7);
$t138 = ($t137 === 0);
if ($t138) { break 1; }
$s0 = 83;
return $s0;
} while (false);
do {
$t139 = f586($l0, $l1, 1069977, 7);
$t140 = ($t139 === 0);
if ($t140) { break 1; }
$s0 = 84;
return $s0;
} while (false);
do {
$t141 = f586($l0, $l1, 1069984, 7);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
$s0 = 66;
return $s0;
} while (false);
do {
$t143 = f586($l0, $l1, 1069991, 7);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$s0 = 76;
return $s0;
} while (false);
do {
$t145 = f586($l0, $l1, 1069998, 8);
$t146 = ($t145 === 0);
if ($t146) { break 1; }
$s0 = 49;
return $s0;
} while (false);
do {
$t147 = f586($l0, $l1, 1070006, 8);
$t148 = ($t147 === 0);
if ($t148) { break 1; }
$s0 = 46;
return $s0;
} while (false);
do {
$t149 = f586($l0, $l1, 1070014, 8);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$s0 = 11;
return $s0;
} while (false);
do {
$t151 = f586($l0, $l1, 1070022, 8);
$t152 = ($t151 === 0);
if ($t152) { break 1; }
$s0 = 12;
return $s0;
} while (false);
do {
$t153 = f586($l0, $l1, 1070030, 8);
$t154 = ($t153 === 0);
if ($t154) { break 1; }
$s0 = 22;
return $s0;
} while (false);
do {
$t155 = f586($l0, $l1, 1070038, 8);
$t156 = ($t155 === 0);
if ($t156) { break 1; }
$s0 = 79;
return $s0;
} while (false);
do {
$t157 = f586($l0, $l1, 1070046, 8);
$t158 = ($t157 === 0);
if ($t158) { break 1; }
$s0 = 65;
return $s0;
} while (false);
do {
$t159 = f586($l0, $l1, 1070054, 9);
$t160 = ($t159 === 0);
if ($t160) { break 1; }
$s0 = 81;
return $s0;
} while (false);
do {
$t161 = f586($l0, $l1, 1070063, 9);
$t162 = ($t161 === 0);
if ($t162) { break 1; }
$s0 = 58;
return $s0;
} while (false);
do {
$t163 = f586($l0, $l1, 1070072, 9);
$t164 = ($t163 === 0);
if ($t164) { break 1; }
$s0 = 62;
return $s0;
} while (false);
do {
$t165 = f586($l0, $l1, 1070081, 9);
$t166 = ($t165 === 0);
if ($t166) { break 1; }
$s0 = 85;
return $s0;
} while (false);
do {
$t167 = f586($l0, $l1, 1070090, 9);
$t168 = ($t167 === 0);
if ($t168) { break 1; }
$s0 = 69;
return $s0;
} while (false);
do {
$t169 = f586($l0, $l1, 1070099, 9);
$t170 = ($t169 === 0);
if ($t170) { break 1; }
$s0 = 73;
return $s0;
} while (false);
do {
$t171 = f586($l0, $l1, 1070108, 10);
$t172 = ($t171 === 0);
if ($t172) { break 1; }
$s0 = 80;
return $s0;
} while (false);
do {
$t173 = f586($l0, $l1, 1070118, 10);
$t174 = ($t173 === 0);
if ($t174) { break 1; }
$s0 = 26;
return $s0;
} while (false);
$t175 = f586($l0, $l1, 1068214, 11);
$l2 = ($t175) ? 55 : 4;
} while (false);
return $l2;
}

function f1079($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4294967296; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l2 + 16; $t5 = 1090664; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 20; $t7 = 1610612768; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l2 + 12; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
do {
$t10 = f2606($l1, ($l2 + 12) & 0xFFFFFFFF);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
f2990(1090688, 55, ($l2 + 31) & 0xFFFFFFFF, 1068980, 1090744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l2 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1080($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 16; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 12; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = f447(1074838, 68);
$l1 = $t8;
$t9 = $l6 + 44; $t10 = 14; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 36; $t12 = 14; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 40; $t14 = ($l6 + 12) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6 + 32; $t16 = ($l6 + 4) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1062917, ($l6 + 32) & 0xFFFFFFFF);
$t17 = f2765($l1, ($l6 + 20) & 0xFFFFFFFF);
$t18 = f2628($t17, $l4, $l5);
$l1 = $t18;
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
return $l1;
}

function f1081($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 16; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 12; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = f447(1074232, 69);
$l1 = $t8;
$t9 = $l6 + 44; $t10 = 14; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 36; $t12 = 14; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 40; $t14 = ($l6 + 12) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6 + 32; $t16 = ($l6 + 4) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1062917, ($l6 + 32) & 0xFFFFFFFF);
$t17 = f2765($l1, ($l6 + 20) & 0xFFFFFFFF);
$t18 = f2628($t17, $l4, $l5);
$l1 = $t18;
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
return $l1;
}

function f1082($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = f1331($l1);
$t1 = $t0;
if ($t1) { break 1; }
$l3 = 0;
$t2 = $l0; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
break 2;
} while (false);
$l3 = 0;
$t4 = $l2 + 24; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 16; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 28; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
while (true) {
do {
$t11 = f1331($l1);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l2 + 24; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 16; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
break 3;
} while (false);
$t19 = $l1 + 288; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$t20 = $l1 + 296; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = f1341(unpack('V', $__hbM, $t20)[1]);
$l5 = $t21;
$t22 = $l1 + 296; if ($t22 + 1 > $__hbN) __oob($t22);
$l6 = ord($__hbM[$t22]);
f337($l1);
$t23 = $l1 + 548; if ($t23 + 4 > $__hbN) __oob($t23);
f1338(($l2 + 4) & 0xFFFFFFFF, $l1, $l6, $l4, unpack('V', $__hbM, $t23)[1]);
f1332($l1, $l3, ($l2 + 4) & 0xFFFFFFFF);
$l3 = $l5 | $l3;
f711(($l2 + 16) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l0 + 16; $t25 = $l3; if ($t24 + 2 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1083($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l5;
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
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l6 = ord($__hbM[$t0]);
$t1 = ($l6 === 9);
if ($t1) { break 1; }
f2604(($l5 + 56) & 0xFFFFFFFF, $l4);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t2 = $l5 + 60; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = __mul32((unpack('V', $__hbM, $t2)[1]), 20);
$t3 = $l5 + 56; if ($t3 + 4 > $__hbN) __oob($t3);
$l9 = unpack('V', $__hbM, $t3)[1];
while (true) {
do {
$t4 = $l8;
if ($t4) { break 1; }
do {
$t5 = ($l6 + 4294967224) & 0xFFFFFFFF;
if ($t5 === 0) { break 12; } elseif ($t5 === 1) { break 16; } elseif ($t5 === 2) { break 16; } elseif ($t5 === 3) { break 13; } elseif ($t5 === 4) { break 16; } elseif ($t5 === 5) { break 14; } elseif ($t5 === 6) { break 16; } elseif ($t5 === 7) { break 16; } elseif ($t5 === 8) { break 16; } elseif ($t5 === 9) { break 15; } elseif ($t5 === 10) { break 5; } else { break 1; }
} while (false);
do {
$t6 = ($l6 + 4294967291) & 0xFFFFFFFF;
if ($t6 === 0) { break 8; } elseif ($t6 === 1) { break 16; } elseif ($t6 === 2) { break 16; } elseif ($t6 === 3) { break 16; } elseif ($t6 === 4) { break 4; } elseif ($t6 === 5) { break 5; } else { break 1; }
} while (false);
do {
$t7 = ($l6 + 4294967235) & 0xFFFFFFFF;
if ($t7 === 0) { break 10; } elseif ($t7 === 1) { break 7; } else { break 1; }
} while (false);
$t8 = ($l6 === 17);
if ($t8) { break 8; }
$t9 = ($l6 === 24);
if ($t9) { break 5; }
$t10 = ($l6 === 35);
if ($t10) { break 4; }
break 15;
} while (false);
$t11 = $l9; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l9 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f1023(unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
f306($l7, $t13);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l4 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l5 + 72; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l4; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l5 + 64; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = f1003($l1, $l2, $l3, ($l5 + 64) & 0xFFFFFFFF);
$l1 = $t20;
$l9 = 34;
break 13;
} while (false);
$t21 = f968($l1);
$l8 = $t21;
f337($l1);
f483($l1, $l3, 1, 1);
$l9 = 32;
$t22 = $l3 + 16; if ($t22 + 2 > $__hbN) __oob($t22);
$t23 = f967($l1, $l2, $l8 & 255, 1, ((ord($__hbM[$t22]) | (ord($__hbM[$t22 + 1]) << 8))) & 1);
$l1 = $t23;
break 12;
} while (false);
f337($l1);
$t24 = $l1 + 296; if ($t24 + 8 > $__hbN) __oob($t24);
$l10 = unpack('P', $__hbM, $t24)[1];
f891(($l5 + 84) & 0xFFFFFFFF, $l1);
$l9 = 0;
do {
$t25 = $l1 + 552; if ($t25 + 1 > $__hbN) __oob($t25);
$t26 = ((ord($__hbM[$t25])) === 0);
if ($t26) { break 1; }
$t27 = (((($l10 & 0xFFFFFFFF)) & 255) !== 72);
if ($t27) { break 1; }
$t28 = $l1 + 296; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = f353(ord($__hbM[$t28]));
$t30 = ($t29 === 0);
if ($t30) { break 1; }
f891(($l5 + 84) & 0xFFFFFFFF, $l1);
$l9 = 1;
} while (false);
f1071(($l5 + 24) & 0xFFFFFFFF, $l1, $l9, ($l5 + 84) & 0xFFFFFFFF, $l2);
$l9 = 40;
$t31 = $l5 + 28; if ($t31 + 4 > $__hbN) __oob($t31);
$l1 = unpack('V', $__hbM, $t31)[1];
break 11;
} while (false);
$t32 = $l1 + 552; if ($t32 + 1 > $__hbN) __oob($t32);
$t33 = ((ord($__hbM[$t32])) === 0);
if ($t33) { break 9; }
break 4;
} while (false);
$t34 = f359($l1);
$t35 = ($t34 === 0);
if ($t35) { break 8; }
f283($l1, 5);
f283($l1, 75);
$t36 = $l1 + 296; if ($t36 + 1 > $__hbN) __oob($t36);
f863(($l5 + 64) & 0xFFFFFFFF, $l1, ord($__hbM[$t36]));
$t37 = $l5 + 72; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l5 + 76; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l1 + 548; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = f1220(unpack('V', $__hbM, $t37)[1], unpack('V', $__hbM, $t38)[1], $l2, unpack('V', $__hbM, $t39)[1]);
f273(($l5 + 8) & 0xFFFFFFFF, $l1, $t40);
$t41 = $l5 + 12; if ($t41 + 4 > $__hbN) __oob($t41);
$l1 = unpack('V', $__hbM, $t41)[1];
$t42 = $l5 + 8; if ($t42 + 1 > $__hbN) __oob($t42);
$l9 = ord($__hbM[$t42]);
break 9;
} while (false);
$t43 = $l1 + 552; if ($t43 + 1 > $__hbN) __oob($t43);
$t44 = ((ord($__hbM[$t43])) === 0);
if ($t44) { break 7; }
f1136(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 37;
$t45 = $l5 + 20; if ($t45 + 4 > $__hbN) __oob($t45);
$l1 = unpack('V', $__hbM, $t45)[1];
break 8;
} while (false);
$t46 = $l1 + 552; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) === 0);
if ($t47) { break 6; }
} while (false);
$l9 = 38;
$t48 = f1221($l1, $l2, $l3);
$l1 = $t48;
break 6;
} while (false);
$t49 = $l1 + 552; if ($t49 + 1 > $__hbN) __oob($t49);
$t50 = ((ord($__hbM[$t49])) === 0);
if ($t50) { break 4; }
f1222(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 35;
$t51 = $l5 + 36; if ($t51 + 4 > $__hbN) __oob($t51);
$l1 = unpack('V', $__hbM, $t51)[1];
break 5;
} while (false);
$t52 = f1127($l1);
$t53 = ($t52 === 0);
if ($t53) { break 3; }
f283($l1, 75);
$t54 = $l1 + 296; if ($t54 + 1 > $__hbN) __oob($t54);
f863(($l5 + 64) & 0xFFFFFFFF, $l1, ord($__hbM[$t54]));
$t55 = $l5 + 72; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l5 + 76; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = $l1 + 548; if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = f1220(unpack('V', $__hbM, $t55)[1], unpack('V', $__hbM, $t56)[1], $l2, unpack('V', $__hbM, $t57)[1]);
f273(($l5 + 40) & 0xFFFFFFFF, $l1, $t58);
$t59 = $l5 + 44; if ($t59 + 4 > $__hbN) __oob($t59);
$l1 = unpack('V', $__hbM, $t59)[1];
$t60 = $l5 + 40; if ($t60 + 1 > $__hbN) __oob($t60);
$l9 = ord($__hbM[$t60]);
break 4;
} while (false);
$t61 = $l1 + 552; if ($t61 + 1 > $__hbN) __oob($t61);
$t62 = ((ord($__hbM[$t61])) === 0);
if ($t62) { break 2; }
$l9 = 39;
$t63 = f1223($l1, $l2, $l3);
$l1 = $t63;
break 3;
} while (false);
$t64 = $l1 + 552; if ($t64 + 1 > $__hbN) __oob($t64);
$t65 = ((ord($__hbM[$t64])) === 0);
if ($t65) { break 1; }
f337($l1);
f1091(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 36;
$t66 = $l5 + 52; if ($t66 + 4 > $__hbN) __oob($t66);
$l1 = unpack('V', $__hbM, $t66)[1];
break 2;
} while (false);
do {
$t67 = f895($l1);
$t68 = $t67;
if ($t68) { break 1; }
f251($l5, $l1);
$t69 = $l5 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
$l1 = unpack('V', $__hbM, $t69)[1];
$t70 = $l5; if ($t70 + 1 > $__hbN) __oob($t70);
$l9 = ord($__hbM[$t70]);
break 2;
} while (false);
do {
$t71 = f1017($l3, 4);
$t72 = $t71;
if ($t72) { break 1; }
do {
$t73 = $l1 + 552; if ($t73 + 1 > $__hbN) __oob($t73);
$t74 = ord($__hbM[$t73]);
if ($t74) { break 1; }
$l9 = 33;
$t75 = $l1 + 288; if ($t75 + 4 > $__hbN) __oob($t75);
$t76 = unpack('V', $__hbM, $t75)[1];
$t77 = f334($l1, 39);
$t78 = f1092($l1, $t76, $t77, 3);
$l1 = $t78;
break 3;
} while (false);
$l9 = 33;
$t79 = f1224($l1, $l2, 3, $l3);
$l1 = $t79;
break 2;
} while (false);
$l9 = 33;
$t80 = f1225($l1, $l2, $l3);
$l1 = $t80;
} while (false);
$t81 = $l0; $t82 = $l9; if ($t81 + 1 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$__hbG0 = ($l5 + 112) & 0xFFFFFFFF;
}

function f1084($l0, $l1, $l2) {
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
$l3 = ($__hbG0 - 224) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 207; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = $l1 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$l6 = $l5;
do {
$t2 = $l1 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 168);
if ($t3) { break 1; }
f838(($l3 + 128) & 0xFFFFFFFF, $l1);
do {
$t4 = f2538($l2);
$t5 = $t4;
if ($t5) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
f2604(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t6 = $l3 + 44; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = __mul32((unpack('V', $__hbM, $t6)[1]), 20);
$t7 = $l3 + 40; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
while (true) {
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$t9 = $l9; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l9 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f1067(unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
f306($l7, $t11);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f688($l2, ($l3 + 128) & 0xFFFFFFFF);
$t12 = $l1 + 288; if ($t12 + 4 > $__hbN) __oob($t12);
$l6 = unpack('V', $__hbM, $t12)[1];
} while (false);
f346(($l3 + 48) & 0xFFFFFFFF, $l1);
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l12 = unpack('P', $__hbM, $t13)[1];
$l9 = 1;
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
$t14 = $l1 + 296; if ($t14 + 8 > $__hbN) __oob($t14);
$l7 = ((unpack('P', $__hbM, $t14)[1]) & 0xFFFFFFFF);
$l8 = $l7 & 255;
$t15 = ($l8 !== 39);
if ($t15) { break 1; }
$l8 = 0;
$l7 = 0;
break 2;
} while (false);
do {
$t16 = ($l8 === 49);
if ($t16) { break 1; }
$t17 = ($l8 !== 81);
if ($t17) { break 3; }
$l7 = 1;
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l8 = 1;
$l7 = 0;
} while (false);
f337($l1);
do {
$t18 = $l1 + 296; if ($t18 + 8 > $__hbN) __oob($t18);
$l13 = unpack('P', $__hbM, $t18)[1];
$t19 = (((int)((($l13 & 256) === 0))) === 0);
if ($t19) { break 1; }
$l10 = ($l12 & 0xFFFFFFFF);
$l11 = (($l13 & 0xFFFFFFFF)) & 255;
$t20 = $l8 & ((int)(($l11 === 9)));
if ($t20) { break 6; }
$t21 = $l9 & ((int)(($l11 === 22)));
if ($t21) { break 3; }
$t22 = ($l7 === 0);
if ($t22) { break 1; }
f2604(($l3 + 32) & 0xFFFFFFFF, $l2);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$t23 = $l3 + 36; if ($t23 + 4 > $__hbN) __oob($t23);
$l9 = __mul32((unpack('V', $__hbM, $t23)[1]), 20);
$t24 = $l3 + 32; if ($t24 + 4 > $__hbN) __oob($t24);
$l2 = unpack('V', $__hbM, $t24)[1];
do {
while (true) {
$t25 = ($l9 === 0);
if ($t25) { break 2; }
$t26 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l2 + 4; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = f1023(unpack('V', $__hbM, $t26)[1], unpack('V', $__hbM, $t27)[1]);
f306($l8, $t28);
$l9 = ($l9 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l3 + 144; $t30 = 0; if ($t29 + 2 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255);
$t31 = $l3 + 128; $t32 = 0; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f1091(($l3 + 24) & 0xFFFFFFFF, $l1, $l10, ($l3 + 128) & 0xFFFFFFFF);
$t33 = $l3 + 28; if ($t33 + 4 > $__hbN) __oob($t33);
$l2 = unpack('V', $__hbM, $t33)[1];
$l8 = 66;
break 8;
} while (false);
__copy($__hbM, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 80);
f348($l1, ($l3 + 128) & 0xFFFFFFFF);
$t34 = $l1 + 296; if ($t34 + 1 > $__hbN) __oob($t34);
$l7 = ord($__hbM[$t34]);
$l9 = 0;
} while (false);
$t35 = (($l7 & 255) === 9);
if ($t35) { break 2; }
f2604(($l3 + 8) & 0xFFFFFFFF, $l2);
$l5 = ($l1 + 320) & 0xFFFFFFFF;
$t36 = $l3 + 12; if ($t36 + 4 > $__hbN) __oob($t36);
$l8 = __mul32((unpack('V', $__hbM, $t36)[1]), 20);
$t37 = $l3 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$l2 = unpack('V', $__hbM, $t37)[1];
while (true) {
$t38 = ($l8 === 0);
if ($t38) { break 4; }
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l2 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = f1023(unpack('V', $__hbM, $t39)[1], unpack('V', $__hbM, $t40)[1]);
f306($l5, $t41);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2604(($l3 + 16) & 0xFFFFFFFF, $l2);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$t42 = $l3 + 20; if ($t42 + 4 > $__hbN) __oob($t42);
$l9 = __mul32((unpack('V', $__hbM, $t42)[1]), 20);
$t43 = $l3 + 16; if ($t43 + 4 > $__hbN) __oob($t43);
$l2 = unpack('V', $__hbM, $t43)[1];
do {
while (true) {
$t44 = ($l9 === 0);
if ($t44) { break 2; }
$t45 = $l2; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l2 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = f1023(unpack('V', $__hbM, $t45)[1], unpack('V', $__hbM, $t46)[1]);
f306($l8, $t47);
$l9 = ($l9 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 64;
$t48 = f1092($l1, $l6, 1, 5);
$l2 = $t48;
$t49 = (($l4 & 1) === 0);
if ($t49) { break 5; }
$t50 = $l2 + 68; $t51 = 1; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
break 5;
} while (false);
$t52 = $l3 + 144; $t53 = 0; if ($t52 + 2 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255);
$t54 = $l3 + 128; $t55 = 0; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 8; if ($t56 + 8 > $__hbN) __oob($t56);
$t57 = $l3 + 216; $t58 = unpack('P', $__hbM, $t56)[1]; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l2; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l3 + 208; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = f1003($l1, $l5, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l2 = $t62;
$l8 = 65;
break 3;
} while (false);
do {
$t63 = (($l7 & 255) === 22);
if ($t63) { break 1; }
f316($l3, $l1);
$t64 = $l3 + 4; if ($t64 + 4 > $__hbN) __oob($t64);
$l2 = unpack('V', $__hbM, $t64)[1];
$t65 = $l3; if ($t65 + 1 > $__hbN) __oob($t65);
$l8 = ord($__hbM[$t65]);
f807($l1);
$t66 = ($l9 === 0);
if ($t66) { break 5; }
f376(($l3 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$l8 = 64;
$t67 = f1092($l1, $l6, 0, 5);
$l2 = $t67;
$t68 = (($l4 & 1) === 0);
if ($t68) { break 2; }
$t69 = $l2 + 68; $t70 = 1; if ($t69 + 1 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255);
break 2;
} while (false);
$t71 = $l1 + 544; if ($t71 + 4 > $__hbN) __oob($t71);
$l9 = unpack('V', $__hbM, $t71)[1];
$t72 = $l3 + 216; $t73 = 0; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l3 + 208; $t75 = $l10; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 548; if ($t76 + 4 > $__hbN) __oob($t76);
$t77 = $l3 + 212; $t78 = unpack('V', $__hbM, $t76)[1]; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
f422(($l3 + 128) & 0xFFFFFFFF, $l9, ($l3 + 208) & 0xFFFFFFFF);
$t79 = $l3 + 144; $t80 = 64; if ($t79 + 2 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255);
$t81 = $l2 + 8; if ($t81 + 8 > $__hbN) __oob($t81);
$t82 = $l3 + 216; $t83 = unpack('P', $__hbM, $t81)[1]; if ($t82 + 8 > $__hbN) __oob($t82);
__st64($__hbM, $t82, $t83);
$t84 = $l2; if ($t84 + 8 > $__hbN) __oob($t84);
$t85 = $l3 + 208; $t86 = unpack('P', $__hbM, $t84)[1]; if ($t85 + 8 > $__hbN) __oob($t85);
__st64($__hbM, $t85, $t86);
$t87 = f1003($l1, $l5, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l2 = $t87;
$l8 = 65;
break 2;
} while (false);
$t88 = ($l9 === 0);
if ($t88) { break 2; }
} while (false);
f376(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$t89 = $l0; $t90 = $l8; if ($t89 + 1 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255);
$t91 = $l0 + 4; $t92 = $l2; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
$__hbG0 = ($l3 + 224) & 0xFFFFFFFF;
}

function f1085($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f283($l1, 50);
f891(($l2 + 4) & 0xFFFFFFFF, $l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l1 < 40);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l1 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l4, 4, 40);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 4; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 4; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l1 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 12; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l1 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 20; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l1 + 24; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l2 + 28; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l1 + 32; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 36; $t29 = 4294967295; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 2; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1086($l0, $l1) {
$t0 = f509(1080456, 4, 1080460, 104);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1080564, 27);
return $t2;
}

function f1087($l0, $l1) {
$t0 = f509(1080591, 4, 1080595, 104);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1080564, 27);
return $t2;
}

function f1088($l0, $l1) {
$t0 = f447(1074301, 20);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1089($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 12; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0 + 12; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 20; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 4; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 4; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
break 3;
} while (false);
$t11 = $l1 + 12; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 20; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 24; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l0 + 24; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l1 + 4; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l0 + 4; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
break 2;
} while (false);
f1152(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
} while (false);
$t23 = $l0; $t24 = $l2; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f1090($l0, $l1) {
$t0 = f509(1080699, 4, 1080703, 80);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1091($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l4;
f891(($l4 + 28) & 0xFFFFFFFF, $l1);
f977(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
f989(($l4 + 56) & 0xFFFFFFFF, $l1);
$t1 = $l4 + 80; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 76; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 72; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 56; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$t5 = f1229($l1);
$l10 = $t5;
do {
do {
$t6 = ($l9 === 0);
if ($t6) { break 1; }
$t7 = $l4 + 68; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l4 + 108; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 60; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l4 + 100; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
break 2;
} while (false);
$t13 = $l4 + 100; $t14 = 0; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l4 + 108; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l9 = 4;
} while (false);
$t18 = $l4 + 96; $t19 = $l9; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f483($l1, $l3, 1, 1);
do {
$t20 = ($l6 === 0);
if ($t20) { break 1; }
$t21 = f1239($l8, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t21);
} while (false);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
f2604(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t22 = $l4 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$l9 = __mul32((unpack('V', $__hbM, $t22)[1]), 24);
$t23 = $l4 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l6 = unpack('V', $__hbM, $t23)[1];
while (true) {
do {
do {
do {
do {
$t24 = ($l9 === 0);
if ($t24) { break 1; }
$t25 = $l1 + 312; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = ((unpack('V', $__hbM, $t25)[1]) === 0);
if ($t26) { break 2; }
} while (false);
$t27 = $l3 + 16; if ($t27 + 2 > $__hbN) __oob($t27);
$l3 = (ord($__hbM[$t27]) | (ord($__hbM[$t27 + 1]) << 8));
$t28 = $l1 + 548; if ($t28 + 4 > $__hbN) __oob($t28);
$l7 = unpack('V', $__hbM, $t28)[1];
$t29 = $l1 + 544; if ($t29 + 4 > $__hbN) __oob($t29);
$l1 = unpack('V', $__hbM, $t29)[1];
$t30 = $l4 + 104; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l4 + 120; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l4 + 96; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l4 + 112; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
do {
do {
$t36 = $l1 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l6 = unpack('V', $__hbM, $t36)[1];
$t37 = $l6 + 16; if ($t37 + 4 > $__hbN) __oob($t37);
$l9 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l9 < 72);
if ($t38) { break 1; }
$l9 = (($l9 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t39 = $l6; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ($l9 < (unpack('V', $__hbM, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l6 + 16; $t42 = $l9; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l1, 4, 72);
$l9 = $t43;
$t44 = ($l9 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l9 + 4; $t46 = $l7; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l9; $t48 = $l2; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 28; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l9 + 8; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l4 + 36; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l9 + 16; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l4 + 44; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l9 + 24; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l4 + 52; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l9 + 32; $t60 = unpack('V', $__hbM, $t58)[1]; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l9 + 36; $t62 = $l5; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 112; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l9 + 40; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$t66 = $l4 + 120; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l9 + 48; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l9 + 60; $t70 = 4294967295; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
$t71 = $l9 + 56; $t72 = $l10; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l9 + 68; $t74 = $l3 & 1; if ($t73 + 1 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255);
$t75 = $l0 + 4; $t76 = $l9; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = 36; if ($t77 + 1 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255);
$__hbG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
$t79 = f2557(($l6 + 8) & 0xFFFFFFFF);
$t80 = $t79;
if ($t80) { break 2; }
$t81 = $l6; if ($t81 + 4 > $__hbN) __oob($t81);
$t82 = (($l6 + 4) & 0xFFFFFFFF); if ($t82 + 4 > $__hbN) __oob($t82);
$t83 = f1240(unpack('V', $__hbM, $t81)[1], unpack('V', $__hbM, $t82)[1]);
f306($l7, $t83);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

