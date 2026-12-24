<?php
namespace AstroValidation;
function f1196($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 1;
do {
$t0 = f1197($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$l2 = ord($__hbM[$t2]);
$t3 = f845($l2);
$t4 = $t3;
if ($t4) { break 1; }
do {
$l3 = $l2 & 255;
$l4 = ($l3 + 4294967189) & 0xFFFFFFFF;
$t5 = ($l4 > 17);
if ($t5) { break 1; }
$t6 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 131137;
if ($t6) { break 2; }
} while (false);
do {
do {
$t7 = ($l3 + 4294967212) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 2; } elseif ($t7 === 4) { break 3; } else { break 1; }
} while (false);
$t8 = ($l3 === 5);
if ($t8) { break 2; }
$t9 = ($l3 === 168);
if ($t9) { break 2; }
} while (false);
$t10 = f927($l2);
$t11 = $t10;
if ($t11) { break 1; }
$l1 = 0;
$t12 = $l0 + 553; if ($t12 + 1 > $__hbN) __oob($t12);
$l0 = ord($__hbM[$t12]);
$t13 = f916($l2, ($l0 & 2) >> (1 & 31), ($l0 & 4) >> (2 & 31));
$l0 = $t13;
$t14 = (($l2 & 248) === 80);
if ($t14) { break 1; }
$t15 = ($l0 === 0);
if ($t15) { break 1; }
$l1 = (int)((((($l2 + 4294967216) & 0xFFFFFFFF) & 255) < 215));
} while (false);
return $l1;
}

function f1197($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 1;
do {
$t0 = $l0 + 296; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = f905($l3);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = (($l3 & 254) === 162);
if ($t3) { break 1; }
do {
$l3 = $l3 & 255;
$t4 = ($l3 > 31);
if ($t4) { break 1; }
$t5 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 2822767104;
if ($t5) { break 2; }
$t6 = ($l3 !== 24);
if ($t6) { break 1; }
f764($l1, $l0);
$t7 = $l1 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$l3 = (((ord($__hbM[$t7])) + 4294967195) & 0xFFFFFFFF) & 255;
$l2 = ((int)(($l3 < 10))) & (577 >> ($l3 & 31));
break 2;
} while (false);
$t8 = ((($l3 + 4294967188) & 0xFFFFFFFF) < 3);
if ($t8) { break 1; }
$t9 = ((($l3 + 4294967155) & 0xFFFFFFFF) <= 1);
if ($t9) { break 1; }
$l2 = 0;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1198($l0, $l1, $l2) {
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
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f283($l1, 27);
} while (false);
f977(($l3 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
f980(($l3 + 16) & 0xFFFFFFFF, $l1, 3, 3);
$t3 = $l3 + 44; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = $l3 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) === 0);
if ($t6) { break 1; }
$t7 = $l3 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l3 + 24; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f1043(unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
$t10 = f982($l1);
$l7 = $t10;
f1199($l1);
$t11 = $l1 + 548; if ($t11 + 4 > $__hbN) __oob($t11);
$l8 = unpack('V', $__hbM, $t11)[1];
$t12 = $l1 + 544; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
do {
do {
do {
$t13 = ($l2 === 0);
if ($t13) { break 1; }
do {
do {
$t14 = $l9 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l1 < 28);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t17 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l1 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l2 + 16; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l9, 4, 28);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 4; }
} while (false);
$t23 = $l1 + 20; $t24 = 4294967295; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l1 + 16; $t26 = $l7; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 12; $t28 = $l6; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 8; $t30 = $l5; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 4; $t32 = $l8; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1; $t34 = $l4; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l2 = 3;
break 2;
} while (false);
$t35 = f1200(($l3 + 16) & 0xFFFFFFFF, $l9);
$l10 = $t35;
do {
do {
$t36 = $l9 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = unpack('V', $__hbM, $t36)[1];
$t37 = $l2 + 16; if ($t37 + 4 > $__hbN) __oob($t37);
$l1 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l1 < 32);
if ($t38) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ($l1 < (unpack('V', $__hbM, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l2 + 16; $t42 = $l1; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l9, 4, 32);
$l1 = $t43;
$t44 = ($l1 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l1 + 24; $t46 = 4294967295; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l1 + 20; $t48 = $l7; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 16; $t50 = $l6; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 12; $t52 = $l10; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 8; $t54 = $l5; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 4; $t56 = $l8; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1; $t58 = $l4; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$l2 = 2;
} while (false);
$t59 = $l0 + 4; $t60 = $l1; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = $l2; if ($t61 + 1 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1199($l0) {
do {
$t0 = f334($l0, 100);
$t1 = $t0;
if ($t1) { break 1; }
f352($l0, 134);
} while (false);
}

function f1200($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
do {
do {
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l2 < 24);
if ($t4) { break 1; }
$l2 = (($l2 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t5 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l2 < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l3 + 16; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l1, 4, 24);
$l2 = $t9;
$t10 = ($l2 === 0);
if ($t10) { break 3; }
} while (false);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t11 = $l0 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l2 + 16; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l2 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l2; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
} while (false);
$s0 = $l2;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1201($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f1164(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = f1192($l1);
$l6 = $t3;
$t4 = $l0 + 20; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = $l6; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 12; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; $t11 = $l4; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = $l0; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 548; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 4; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1202($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 19);
if ($t1) { break 1; }
$l1 = 255;
$l3 = 0;
break 2;
} while (false);
f337($l1);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ord($__hbM[$t3]);
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1203($l0, $l1) {
$t0 = f509(1078154, 4, 1078158, 35);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1204($l0, $l1) {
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
$l2 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f1180(($l2 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 24; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
do {
do {
while (true) {
$t3 = $l1 + 296; if ($t3 + 8 > $__hbN) __oob($t3);
$l12 = unpack('P', $__hbM, $t3)[1];
$t4 = (($l12 & 256) !== 0);
if ($t4) { break 2; }
do {
$l6 = (($l12 & 0xFFFFFFFF)) & 255;
$t5 = ($l6 === 126);
if ($t5) { break 1; }
do {
$t6 = ($l6 === 108);
if ($t6) { break 1; }
$t7 = ($l6 !== 96);
if ($t7) { break 4; }
f337($l1);
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
f828($l2, unpack('V', $__hbM, $t8)[1], $l3, unpack('V', $__hbM, $t9)[1], $l5, $l4, 1);
$l5 = 36;
$t10 = $l2 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
continue 3;
} while (false);
f337($l1);
do {
$t11 = f1159($l1, 0);
$t12 = $t11;
if ($t12) { break 1; }
f283($l1, 131);
$t13 = $l1 + 548; if ($t13 + 4 > $__hbN) __oob($t13);
$l7 = unpack('V', $__hbM, $t13)[1];
do {
do {
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
$t15 = $l8 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l9 = unpack('V', $__hbM, $t15)[1];
$t16 = $l9 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l6 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l6 < 20);
if ($t17) { break 1; }
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t18 = $l9; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l6 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l9 + 16; $t21 = $l6; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = f2853($l8, 4, 20);
$l6 = $t22;
$t23 = ($l6 === 0);
if ($t23) { break 6; }
} while (false);
$t24 = $l6 + 16; $t25 = 4294967295; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 12; $t27 = $l4; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l6 + 8; $t29 = $l5; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l6 + 4; $t31 = $l7; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6; $t33 = $l3; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = 14;
$l4 = $l6;
continue 3;
} while (false);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t34 = $l2 + 12; if ($t34 + 4 > $__hbN) __oob($t34);
$l7 = unpack('V', $__hbM, $t34)[1];
$t35 = $l2 + 8; if ($t35 + 1 > $__hbN) __oob($t35);
$l8 = ord($__hbM[$t35]);
f283($l1, 131);
$t36 = $l1 + 548; if ($t36 + 4 > $__hbN) __oob($t36);
$l10 = unpack('V', $__hbM, $t36)[1];
do {
do {
$t37 = $l1 + 544; if ($t37 + 4 > $__hbN) __oob($t37);
$l11 = unpack('V', $__hbM, $t37)[1];
$t38 = $l11 + 8; if ($t38 + 4 > $__hbN) __oob($t38);
$l9 = unpack('V', $__hbM, $t38)[1];
$t39 = $l9 + 16; if ($t39 + 4 > $__hbN) __oob($t39);
$l6 = unpack('V', $__hbM, $t39)[1];
$t40 = ($l6 < 28);
if ($t40) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t41 = $l9; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = ($l6 < (unpack('V', $__hbM, $t41)[1]));
if ($t42) { break 1; }
$t43 = $l9 + 16; $t44 = $l6; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = f2853($l11, 4, 28);
$l6 = $t45;
$t46 = ($l6 === 0);
if ($t46) { break 5; }
} while (false);
$t47 = $l6 + 24; $t48 = 4294967295; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l6 + 20; $t50 = $l7; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 16; $t52 = $l8; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l6 + 12; $t54 = $l4; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l6 + 8; $t56 = $l5; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$t57 = $l6 + 4; $t58 = $l10; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l6; $t60 = $l3; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$l5 = 19;
$l4 = $l6;
continue 2;
} while (false);
f346(($l2 + 32) & 0xFFFFFFFF, $l1);
f337($l1);
do {
$t61 = f1159($l1, 0);
$t62 = $t61;
if ($t62) { break 1; }
$t63 = $l1 + 544; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = $l1 + 548; if ($t64 + 4 > $__hbN) __oob($t64);
f827(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t63)[1], $l3, unpack('V', $__hbM, $t64)[1], $l5, $l4, 1);
$t65 = $l2 + 20; if ($t65 + 4 > $__hbN) __oob($t65);
$l4 = unpack('V', $__hbM, $t65)[1];
f376(($l2 + 32) & 0xFFFFFFFF);
$l5 = 35;
continue 2;
} while (false);
break;
}
__copy($__hbM, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 80);
f348($l1, ($l2 + 112) & 0xFFFFFFFF);
} while (false);
$t66 = $l0 + 4; $t67 = $l4; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = $l5; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$__hbG0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1205($l0, $l1) {
$t0 = f447(1081370, 38);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1206($l0, $l1) {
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
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f283($l1, 109);
$t1 = $l2 + 72; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 64; $t4 = 4; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 76; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l3 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 + 8 > $__hbN) __oob($t8);
$l5 = ((unpack('P', $__hbM, $t8)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t9 = ($l6 === 0);
if ($t9) { break 1; }
$t10 = ($l6 === 132);
if ($t10) { break 1; }
do {
do {
$t11 = (($l4 & 1) === 0);
if ($t11) { break 1; }
$t12 = $l1 + 288; if ($t12 + 8 > $__hbN) __oob($t12);
$l10 = unpack('P', $__hbM, $t12)[1];
$l4 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
f283($l1, 100);
$t13 = $l1 + 296; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = (($l5 & 255) === 132);
if ($t14) { break 2; }
$t15 = $l1 + 288; if ($t15 + 8 > $__hbN) __oob($t15);
$l10 = unpack('P', $__hbM, $t15)[1];
$l4 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
} while (false);
$l6 = ($l10 & 0xFFFFFFFF);
$l5 = $l5 & 255;
$t16 = ($l5 === 160);
if ($t16) { break 4; }
$t17 = ($l5 === 102);
if ($t17) { break 2; }
$t18 = ($l5 !== 108);
if ($t18) { break 3; }
$t19 = f1209($l6, $l4);
f306($l3, $t19);
f337($l1);
f316(($l2 + 24) & 0xFFFFFFFF, $l1);
f283($l1, 131);
f283($l1, 99);
f316(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 20; if ($t20 + 4 > $__hbN) __oob($t20);
$l5 = unpack('V', $__hbM, $t20)[1];
$t21 = $l2 + 16; if ($t21 + 1 > $__hbN) __oob($t21);
$l7 = ord($__hbM[$t21]);
$l4 = 0;
$t22 = $l2 + 60; $t23 = 0; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l2 + 56; $t25 = 4294967295; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 48; $t27 = 0; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 40; $t29 = 1; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l2 + 32; $t31 = $l10; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l8 = $t32;
$t33 = $l1 + 544; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l1 + 548; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = f818(unpack('V', $__hbM, $t33)[1], $l6, unpack('V', $__hbM, $t34)[1], 0, 5, $l8, $l7, $l5, 0, 0, 1);
f286(($l2 + 64) & 0xFFFFFFFF, 0, $t35);
continue 6;
} while (false);
f283($l1, 132);
$t36 = $l0; $t37 = $l9; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 24; $t39 = 4294967295; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 548; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l0 + 4; $t42 = unpack('V', $__hbM, $t40)[1]; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 64; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0 + 8; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l2 + 72; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0 + 16; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t49 = f1210($l6, $l4);
f306($l3, $t49);
f337($l1);
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 0;
continue 4;
} while (false);
f864(($l2 + 32) & 0xFFFFFFFF, $l1);
$t50 = f423($l1, ($l2 + 32) & 0xFFFFFFFF);
$l5 = $t50;
$l7 = 64;
break 2;
} while (false);
f380(($l2 + 32) & 0xFFFFFFFF, $l1);
$t51 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l5 = $t51;
$l7 = 5;
} while (false);
f283($l1, 99);
f316($l2, $l1);
$l4 = 0;
$t52 = $l1 + 544; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = $l1 + 548; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2; if ($t54 + 1 > $__hbN) __oob($t54);
$t55 = $l2 + 4; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = f818(unpack('V', $__hbM, $t52)[1], $l6, unpack('V', $__hbM, $t53)[1], 0, $l7, $l5, ord($__hbM[$t54]), unpack('V', $__hbM, $t55)[1], 0, 0, 0);
f286(($l2 + 64) & 0xFFFFFFFF, 0, $t56);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1207($l0, $l1) {
$t0 = f509(1078684, 4, 1078688, 57);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1208($l0, $l1) {
$t0 = f509(1078476, 4, 1078480, 36);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1209($l0, $l1) {
$t0 = f447(1080396, 60);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1210($l0, $l1) {
$t0 = f447(1080155, 55);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1211($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$l2 = (($l3 & 0xFFFFFFFF)) & 255;
$t1 = ($l2 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 4; } else { break 1; }
} while (false);
$t2 = ((($l2 + 4294967134) & 0xFFFFFFFF) < 2);
if ($t2) { break 2; }
$t3 = ($l2 === 123);
if ($t3) { break 3; }
$t4 = ($l2 === 130);
if ($t4) { break 3; }
} while (false);
$l1 = 1;
$t5 = (((int)((($l3 & 256) === 0))) === 0);
if ($t5) { break 2; }
$t6 = f1169($l0);
$t7 = $t6;
if ($t7) { break 2; }
$t8 = f1196($l0);
$s0 = $t8 ^ 1;
return $s0;
} while (false);
$l1 = 1;
} while (false);
return $l1;
}

function f1212($l0, $l1) {
$t0 = f509(1078629, 4, 1078633, 51);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1213($l0, $l1) {
$t0 = f509(1079674, 4, 1079678, 47);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1214($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 20);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 20);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l3 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l3; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
return $l3;
}

function f1215($l0, $l1, $l2, $l3) {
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
$l13 = 0;
$l14 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1027(($l4 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 28; if ($t0 + 1 > $__hbN) __oob($t0);
$l5 = ord($__hbM[$t0]);
$t1 = $l4 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 20; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
$t3 = f334($l1, 126);
$l8 = $t3;
do {
do {
do {
do {
$t4 = $l1 + 296; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) + 4294967189) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 1; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$t6 = f963($l1);
$l9 = $t6;
f1199($l1);
$t7 = $l3 + 16; if ($t7 + 2 > $__hbN) __oob($t7);
$l10 = (ord($__hbM[$t7]) | (ord($__hbM[$t7 + 1]) << 8));
$t8 = $l1 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l11 = unpack('V', $__hbM, $t8)[1];
do {
do {
$t9 = $l1 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$l12 = unpack('V', $__hbM, $t9)[1];
$t10 = $l12 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = unpack('V', $__hbM, $t10)[1];
$t11 = $l3 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l1 < 28);
if ($t12) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t13 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l1 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l3 + 16; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$t17 = f2853($l12, 4, 28);
$l1 = $t17;
$t18 = ($l1 === 0);
if ($t18) { break 3; }
} while (false);
$t19 = $l1 + 25; $t20 = $l8; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 24; $t22 = $l5; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 20; $t24 = 4294967295; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 16; $t26 = $l9; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 12; $t28 = $l6; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 8; $t30 = $l7; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = $l1 + 4; $t32 = $l11; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1; $t34 = $l2; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l3 = 1;
$t35 = $l1 + 26; $t36 = ($l10 >> (5 & 31)) & 1; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
break 3;
} while (false);
do {
$t37 = $l3 + 16; if ($t37 + 1 > $__hbN) __oob($t37);
$t38 = (((ord($__hbM[$t37])) & 32) === 0);
if ($t38) { break 1; }
f668($l1, $l3, 61407, 0);
} while (false);
f977(($l4 + 8) & 0xFFFFFFFF, $l1);
$t39 = $l4 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l10 = unpack('V', $__hbM, $t39)[1];
f980(($l4 + 32) & 0xFFFFFFFF, $l1, 3, 3);
$t40 = $l4 + 60; if ($t40 + 4 > $__hbN) __oob($t40);
$l11 = unpack('V', $__hbM, $t40)[1];
$t41 = f982($l1);
$l12 = $t41;
f1199($l1);
$t42 = $l1 + 548; if ($t42 + 4 > $__hbN) __oob($t42);
$l13 = unpack('V', $__hbM, $t42)[1];
$t43 = $l1 + 544; if ($t43 + 4 > $__hbN) __oob($t43);
$l9 = unpack('V', $__hbM, $t43)[1];
$t44 = f1200(($l4 + 32) & 0xFFFFFFFF, $l9);
$l14 = $t44;
do {
do {
$t45 = $l9 + 8; if ($t45 + 4 > $__hbN) __oob($t45);
$l3 = unpack('V', $__hbM, $t45)[1];
$t46 = $l3 + 16; if ($t46 + 4 > $__hbN) __oob($t46);
$l1 = unpack('V', $__hbM, $t46)[1];
$t47 = ($l1 < 44);
if ($t47) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t48 = $l3; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ($l1 < (unpack('V', $__hbM, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l3 + 16; $t51 = $l1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 2;
} while (false);
$t52 = f2853($l9, 4, 44);
$l1 = $t52;
$t53 = ($l1 === 0);
if ($t53) { break 2; }
} while (false);
$t54 = $l1 + 42; $t55 = 0; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l1 + 41; $t57 = $l8; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$t58 = $l1 + 40; $t59 = $l5; if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l1 + 32; $t61 = 4294967295; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l1 + 28; $t63 = $l12; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 24; $t65 = $l11; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 20; $t67 = $l14; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 16; $t69 = $l10; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 12; $t71 = $l6; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 8; $t73 = $l7; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l1 + 4; $t75 = $l13; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1; $t77 = $l2; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$l3 = 4;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 4; $t79 = $l1; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = $l3; if ($t80 + 1 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f1216($l0, $l1, $l2, $l3) {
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
$l13 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1027(($l4 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 28; if ($t0 + 1 > $__hbN) __oob($t0);
$l5 = ord($__hbM[$t0]);
$t1 = $l4 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 20; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
f980(($l4 + 32) & 0xFFFFFFFF, $l1, 3, 3);
$t3 = $l4 + 60; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
$t4 = f982($l1);
$l9 = $t4;
f1199($l1);
do {
$t5 = $l4 + 32; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l4 + 36; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l4 + 40; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f1217(unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
do {
do {
do {
do {
$t10 = $l3 & 255;
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$t11 = f2538(($l8 + 8) & 0xFFFFFFFF);
$t12 = $t11;
if ($t12) { break 3; }
$t13 = $l8; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l8 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f993(unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
$l10 = $t15;
break 2;
} while (false);
do {
$t16 = ($l9 === 0);
if ($t16) { break 1; }
$t17 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l9 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f1218(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
do {
$t20 = $l8 + 24; if ($t20 + 4 > $__hbN) __oob($t20);
$l10 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l10 === 0);
if ($t21) { break 1; }
$t22 = $l10; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l10 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = f995(unpack('V', $__hbM, $t22)[1], unpack('V', $__hbM, $t23)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t24);
} while (false);
do {
$t25 = $l8 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$l10 = unpack('V', $__hbM, $t25)[1];
$t26 = ($l10 !== 1);
if ($t26) { break 1; }
f2604(($l4 + 8) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
$t27 = $l4 + 12; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ((unpack('V', $__hbM, $t27)[1]) === 0);
if ($t28) { break 3; }
$t29 = $l4 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l10 = unpack('V', $__hbM, $t29)[1];
$t30 = ($l10 === 0);
if ($t30) { break 3; }
$t31 = $l10 + 44; if ($t31 + 1 > $__hbN) __oob($t31);
$t32 = ((ord($__hbM[$t31])) !== 1);
if ($t32) { break 3; }
$t33 = $l10; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l10 + 4; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = f1219(unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1]);
$l10 = $t35;
break 2;
} while (false);
$t36 = $l8; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l8 + 4; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = f996(unpack('V', $__hbM, $t36)[1], unpack('V', $__hbM, $t37)[1], $l10);
$l10 = $t38;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l10);
} while (false);
$t39 = $l1 + 548; if ($t39 + 4 > $__hbN) __oob($t39);
$l11 = unpack('V', $__hbM, $t39)[1];
$t40 = $l1 + 544; if ($t40 + 4 > $__hbN) __oob($t40);
$l12 = unpack('V', $__hbM, $t40)[1];
$t41 = f1200(($l4 + 32) & 0xFFFFFFFF, $l12);
$l13 = $t41;
do {
do {
do {
$t42 = $l12 + 8; if ($t42 + 4 > $__hbN) __oob($t42);
$l10 = unpack('V', $__hbM, $t42)[1];
$t43 = $l10 + 16; if ($t43 + 4 > $__hbN) __oob($t43);
$l1 = unpack('V', $__hbM, $t43)[1];
$t44 = ($l1 < 44);
if ($t44) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t45 = $l10; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = ($l1 < (unpack('V', $__hbM, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l10 + 16; $t48 = $l1; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
$t49 = f2853($l12, 4, 44);
$l1 = $t49;
$t50 = ($l1 === 0);
if ($t50) { break 2; }
} while (false);
$t51 = $l1 + 42; $t52 = $l3; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l1 + 41; $t54 = 0; if ($t53 + 1 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255);
$t55 = $l1 + 40; $t56 = $l5; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$t57 = $l1 + 32; $t58 = 4294967295; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l1 + 28; $t60 = $l9; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1 + 24; $t62 = $l8; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 20; $t64 = $l13; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 16; $t66 = 0; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 12; $t68 = $l6; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 8; $t70 = $l7; if ($t69 + 1 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255);
$t71 = $l1 + 4; $t72 = $l11; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1; $t74 = $l2; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 4; $t76 = $l1; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = 4; if ($t77 + 1 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1217($l0, $l1) {
$t0 = f509(1080910, 4, 1080914, 59);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1218($l0, $l1) {
$t0 = f509(1083185, 4, 1083189, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1219($l0, $l1) {
$t0 = f509(1079619, 4, 1079623, 51);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1220($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f447(1081408, 47);
$t5 = f2628($t4, $l2, $l3);
$l1 = $t5;
$t6 = $l4 + 28; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 24; $t9 = ($l4 + 4) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1061684, ($l4 + 24) & 0xFFFFFFFF);
$t10 = f2765($l1, ($l4 + 12) & 0xFFFFFFFF);
$l1 = $t10;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1221($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
$t0 = f334($l0, 62);
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
f283($l0, 61);
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 160);
if ($t3) { break 1; }
$t4 = f1237($l0, $l1, $l2);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f1238($l0, $l1, $l3, $l2);
return $t5;
}

function f1222($l0, $l1, $l2, $l3) {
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
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f283($l1, 72);
f891(($l4 + 36) & 0xFFFFFFFF, $l1);
f977(($l4 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
f283($l1, 103);
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) & 255) === 58);
if ($t2) { break 1; }
f323(($l4 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l4 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 16; if ($t4 + 1 > $__hbN) __oob($t4);
$l7 = ord($__hbM[$t4]);
break 2;
} while (false);
$t5 = $l1 + 288; if ($t5 + 8 > $__hbN) __oob($t5);
$l11 = unpack('P', $__hbM, $t5)[1];
f337($l1);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 101);
if ($t8) { break 1; }
do {
do {
$t9 = $l7 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = $l8 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l6 < 12);
if ($t11) { break 1; }
$l6 = (($l6 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t12 = $l8; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l6 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l8 + 16; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = f2853($l7, 4, 12);
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 4; }
} while (false);
$t18 = $l6 + 8; $t19 = 4294967295; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l6; $t21 = $l11; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$l7 = 3;
break 2;
} while (false);
$l6 = ($l11 & 0xFFFFFFFF);
$l8 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t22 = $l1 + 304; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = f412($l7, $l6, $l8, ($l6 + (unpack('V', $__hbM, $t22)[1])) & 0xFFFFFFFF, ($l8 - $l6) & 0xFFFFFFFF);
f1171(($l4 + 8) & 0xFFFFFFFF, $l1, $l6, 0, $t23);
$t24 = $l4 + 12; if ($t24 + 4 > $__hbN) __oob($t24);
$l7 = unpack('V', $__hbM, $t24)[1];
$t25 = $l4 + 8; if ($t25 + 1 > $__hbN) __oob($t25);
$l8 = ord($__hbM[$t25]);
$t26 = f1192($l1);
$l9 = $t26;
$t27 = $l1 + 544; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l1 + 548; if ($t28 + 4 > $__hbN) __oob($t28);
f408($l4, unpack('V', $__hbM, $t27)[1], $l6, unpack('V', $__hbM, $t28)[1], $l8, $l7, $l9);
$l7 = 32;
$t29 = $l4 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$l6 = unpack('V', $__hbM, $t29)[1];
} while (false);
f807($l1);
$t30 = $l1 + 548; if ($t30 + 4 > $__hbN) __oob($t30);
$l8 = unpack('V', $__hbM, $t30)[1];
f483($l1, $l3, 1, 1);
$t31 = $l3 + 16; if ($t31 + 2 > $__hbN) __oob($t31);
$l9 = (ord($__hbM[$t31]) | (ord($__hbM[$t31 + 1]) << 8));
do {
do {
$t32 = $l1 + 544; if ($t32 + 4 > $__hbN) __oob($t32);
$l10 = unpack('V', $__hbM, $t32)[1];
$t33 = $l10 + 8; if ($t33 + 4 > $__hbN) __oob($t33);
$l3 = unpack('V', $__hbM, $t33)[1];
$t34 = $l3 + 16; if ($t34 + 4 > $__hbN) __oob($t34);
$l1 = unpack('V', $__hbM, $t34)[1];
$t35 = ($l1 < 60);
if ($t35) { break 1; }
$l1 = (($l1 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t36 = $l3; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = ($l1 < (unpack('V', $__hbM, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l3 + 16; $t39 = $l1; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
break 2;
} while (false);
$t40 = f2853($l10, 4, 60);
$l1 = $t40;
$t41 = ($l1 === 0);
if ($t41) { break 2; }
} while (false);
$t42 = $l1 + 4; $t43 = $l8; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1; $t45 = $l2; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 36; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l1 + 8; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l4 + 44; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l1 + 16; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l4 + 52; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l1 + 24; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l4 + 60; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l1 + 32; $t57 = unpack('V', $__hbM, $t55)[1]; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 48; $t59 = 4294967295; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$t60 = $l1 + 40; $t61 = $l7; if ($t60 + 1 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255);
$t62 = $l1 + 36; $t63 = $l5; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 56; $t65 = $l9 & 1; if ($t64 + 1 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255);
$t66 = $l1 + 44; $t67 = $l6; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 4; $t69 = $l1; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = 35; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1223($l0, $l1, $l2) {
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
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f283($l0, 77);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = f1228($l0);
__copy($__hbM, ($l3 + 4) & 0xFFFFFFFF, $t2, 44);
f483($l0, $l2, 1, 1);
$t3 = $l2 + 16; if ($t3 + 2 > $__hbN) __oob($t3);
$l5 = (ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8));
$t4 = $l0 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
do {
do {
$t5 = $l0 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l7 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l0 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l0 < 72);
if ($t8) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t9 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l0 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2 + 16; $t12 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l7, 4, 72);
$l0 = $t13;
$t14 = $l0;
if ($t14) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l0 + 12; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 8; $t18 = $l8; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
__copy($__hbM, ($l0 + 16) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, 44);
$t23 = $l0 + 68; $t24 = $l5 & 1; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l0 + 60; $t26 = 4294967295; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1224($l0, $l1, $l2, $l3) {
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f1017($l3, 2);
$l5 = $t0;
f283($l0, 22);
$t1 = f334($l0, 143);
$l6 = $t1;
f1232(($l4 + 4) & 0xFFFFFFFF, $l0, $l2, $l5, $l6);
$t2 = f1233($l0, $l1, ($l4 + 4) & 0xFFFFFFFF, $l5, $l6, $l2, 0, $l3);
$l0 = $t2;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1225($l0, $l1, $l2) {
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f1017($l2, 2);
$l4 = $t0;
f283($l0, 22);
f1232(($l3 + 4) & 0xFFFFFFFF, $l0, 6, $l4, 0);
$t1 = f1233($l0, $l1, ($l3 + 4) & 0xFFFFFFFF, $l4, 0, 6, 0, $l2);
$l0 = $t1;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1226($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = unpack('P', $__hbM, $t0)[1];
f283($l1, 109);
$l3 = ($l4 & 0xFFFFFFFF);
f330(($l2 + 8) & 0xFFFFFFFF, $l1, 132, 100, $l3, ((__shru64($l4, 32)) & 0xFFFFFFFF));
f283($l1, 132);
$t1 = $l0; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 24; $t4 = 4294967295; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l2 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 16; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1227($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l3 = ((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967136) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } else { break 1; }
} while (false);
$t3 = ($l4 === 108);
if ($t3) { break 2; }
} while (false);
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 7; }
f864(($l2 + 48) & 0xFFFFFFFF, $l1);
$t5 = f423($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t5;
$l1 = 0;
break 9;
} while (false);
f1093(($l2 + 32) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 36; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 32; if ($t7 + 1 > $__hbN) __oob($t7);
$l3 = ord($__hbM[$t7]);
$t8 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 7; } elseif ($t8 === 2) { break 7; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 5; } else { break 7; }
} while (false);
f380(($l2 + 48) & 0xFFFFFFFF, $l1);
$t9 = f382($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t9;
$l1 = 1;
break 7;
} while (false);
$t10 = f1234(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f281(($l2 + 40) & 0xFFFFFFFF, $l1, $t10);
$t11 = $l2 + 44; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2 + 40; if ($t12 + 1 > $__hbN) __oob($t12);
$l1 = ord($__hbM[$t12]);
break 6;
} while (false);
$t13 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l4 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1235(unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
f281(($l2 + 24) & 0xFFFFFFFF, $l1, $t15);
$t16 = $l2 + 28; if ($t16 + 4 > $__hbN) __oob($t16);
$l4 = unpack('V', $__hbM, $t16)[1];
$t17 = $l2 + 24; if ($t17 + 1 > $__hbN) __oob($t17);
$l1 = ord($__hbM[$t17]);
break 5;
} while (false);
$l1 = 2;
break 4;
} while (false);
$t18 = f2548($l4);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
$l1 = 3;
break 3;
} while (false);
$t20 = f1235(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f281($l2, $l1, $t20);
$t21 = $l2 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l4 = unpack('V', $__hbM, $t21)[1];
$t22 = $l2; if ($t22 + 1 > $__hbN) __oob($t22);
$l1 = ord($__hbM[$t22]);
break 2;
} while (false);
$t23 = $l2 + 52; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 48; $t26 = $l3; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
f2577(($l2 + 16) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t27 = $l2 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l2 + 20; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = f1234(unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1]);
f281(($l2 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l2 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$l4 = unpack('V', $__hbM, $t30)[1];
$t31 = $l2 + 8; if ($t31 + 1 > $__hbN) __oob($t31);
$l1 = ord($__hbM[$t31]);
} while (false);
$t32 = $l0; $t33 = $l1; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l4; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f1228($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l2 = ord($__hbM[$t1]);
$t2 = $l0 + 553; $t3 = $l2 & 127; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
f1150($l1, $l0);
$t4 = $l0 + 553; $t5 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f283($l0, 132);
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
do {
do {
$t7 = $l0 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l0 < 44);
if ($t10) { break 1; }
$l0 = (($l0 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t11 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l0 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l2 + 16; $t14 = $l0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l4, 4, 44);
$l0 = $t15;
$t16 = $l0;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l1 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 16; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l1 + 16; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0 + 24; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l1 + 24; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0 + 32; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l0 + 40; $t34 = 4294967295; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1229($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
f290($l1, $l0, 109, 132);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l0 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l0 < 28);
if ($t5) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t6 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l0 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l4 + 16; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l3, 4, 28);
$l0 = $t10;
$t11 = $l0;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 24; $t23 = 4294967295; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

