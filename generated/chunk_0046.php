<?php
namespace AstroPHP\Internal\Generated;
function f1297($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l4 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 123);
if ($t4) { break 2; }
} while (false);
f1287(($l3 + 24) & 0xFFFFFFFF, $l0);
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = f514($l0);
f1290(($l3 + 32) & 0xFFFFFFFF, $l0);
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
do {
do {
do {
do {
do {
$t10 = ($l5 + 1) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } else { break 1; }
} while (false);
$t11 = $l2; $t12 = 0; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
break 4;
} while (false);
do {
$t13 = ($l4 < 128);
if ($t13) { break 1; }
$t14 = $l3 + 44; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
f395(($l3 + 16) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
do {
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l0 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ((((unpack('V', $__astroPHP_M, $t17)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t20) { break 1; }
f2851($l1, $l0);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
} while (false);
do {
$t22 = ($l0 === 0);
if ($t22) { break 1; }
__copy($__astroPHP_M, $l4, $l5, $l0);
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 4; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l0) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 4;
} while (false);
do {
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l0 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l0 !== (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
f2856($l1);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l0 = unpack('V', $__astroPHP_M, $t29)[1];
} while (false);
$t30 = $l0; $t31 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 4; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 3;
} while (false);
f1295($l0, $l4, $l1);
break 2;
} while (false);
do {
do {
$t35 = ($l4 === 65533);
if ($t35) { break 1; }
$t36 = ($l4 >= 128);
if ($t36) { break 2; }
do {
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l0 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l0 !== (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
f2856($l1);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l0 = unpack('V', $__astroPHP_M, $t40)[1];
} while (false);
$t41 = $l0; $t42 = $l4; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__astroPHP_M, $t43)[1]) + 1) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
$t46 = $l0 + 75; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) === 0);
if ($t47) { break 1; }
do {
$t48 = $l1 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l0 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ((((unpack('V', $__astroPHP_M, $t48)[1]) - $l0) & 0xFFFFFFFF) > 6);
if ($t50) { break 1; }
f2851($l1, 7);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l0 = unpack('V', $__astroPHP_M, $t51)[1];
} while (false);
$t52 = 0 + 1067258; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 3; $t54 = unpack('V', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = 0 + 1067255; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l0; $t57 = unpack('V', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l1 + 4; $t60 = ((unpack('V', $__astroPHP_M, $t58)[1]) + 7) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = $l3 + 44; $t62 = 0; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
f395(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
do {
$t64 = $l1 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l4 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l3 + 12; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l0 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ((((unpack('V', $__astroPHP_M, $t64)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t67) { break 1; }
f2851($l1, $l0);
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l4 = unpack('V', $__astroPHP_M, $t68)[1];
} while (false);
do {
$t69 = ($l0 === 0);
if ($t69) { break 1; }
__copy($__astroPHP_M, $l4, $l5, $l0);
} while (false);
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l1 + 4; $t72 = ((unpack('V', $__astroPHP_M, $t70)[1]) + $l0) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1298($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073536, 31);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1299($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f1300(($l4 + 4) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], ($l1) ? $l2 : 0, $l3);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1300($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = 1;
f460($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1064032);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l7 = ($l6 + $l8) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l9 = ord($__astroPHP_M[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l7; $t15 = $l10; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__astroPHP_M, $t16)[1]) & (($l8 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = 0;
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l1 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l1 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t31 = $l6; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l11 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = (($l1 + 4294967292) & 0xFFFFFFFF); $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l11; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
} while (false);
$t38 = $l0; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1301($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1304(($l4 + 12) & 0xFFFFFFFF, $l0, $l1);
$t0 = $l0 + 56; $t1 = ($l1 + 1) & 0xFFFFFFFF; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 31; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
f532($l0, ($l4 + 12) & 0xFFFFFFFF, 1, ($l4 + 31) & 0xFFFFFFFF);
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 20; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l4 + 40; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l4 + 32; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l4 + 31; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = f1303($l0, ($l4 + 32) & 0xFFFFFFFF, $l1, $l1, ord($__astroPHP_M[$t11]), $l2, $l3);
$l0 = $t12;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1302($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1304($l4, $l0, $l1);
$l5 = 1;
do {
do {
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ($l6 === (unpack('V', $__astroPHP_M, $t0)[1]));
if ($t1) { break 1; }
do {
do {
$t2 = $l6; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 10);
if ($t3) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l1 !== (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
f2856($l4);
$t7 = $l4 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
$t8 = $l1; $t9 = 10; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 4; $t12 = ((unpack('V', $__astroPHP_M, $t10)[1]) + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l1 = $l6;
} while (false);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4 + 24; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l4 + 16; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = f1303($l0, ($l4 + 16) & 0xFFFFFFFF, $l1, $l6, 1, $l2, $l3);
$l5 = $t19;
break 2;
} while (false);
$t20 = f538($l0);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1303($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 15; $t1 = $l4; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t3 = ($l8 >= $l2);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t5 = ($l10 === $l9);
if ($t5) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t6 = $l10; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l10 = ord($__astroPHP_M[$t6]);
$t7 = $l10 + 1083648; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l9; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 64; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = f515(unpack('V', $__astroPHP_M, $t11)[1], ($l9 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t13);
$l5 = 1;
break 4;
} while (false);
$l11 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t14 = ($l4 !== 32);
if ($t14) { break 1; }
$l2 = $l11;
continue 3;
} while (false);
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t15 = $l10; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l10 = ord($__astroPHP_M[$t15]);
$t16 = $l10 + 1083648; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l2 + $l4) & 0xFFFFFFFF;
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
$t18 = ($l10 !== 36);
if ($t18) { break 1; }
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t19 = $l0 + 52; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l10 === (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 10; }
$t21 = $l10; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) !== 123);
if ($t22) { break 10; }
do {
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l2 = unpack('V', $__astroPHP_M, $t24)[1];
$l10 = ($l4 - $l3) & 0xFFFFFFFF;
$t25 = ((((unpack('V', $__astroPHP_M, $t23)[1]) - $l2) & 0xFFFFFFFF) >= $l10);
if ($t25) { break 1; }
f2851($l1, $l10);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
} while (false);
do {
$t27 = ($l10 === 0);
if ($t27) { break 1; }
__copy($__astroPHP_M, $l2, $l3, $l10);
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l10) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l9 = unpack('V', $__astroPHP_M, $t32)[1];
$l2 = ($l4 - $l3) & 0xFFFFFFFF;
$t33 = ((((unpack('V', $__astroPHP_M, $t31)[1]) - $l9) & 0xFFFFFFFF) >= $l2);
if ($t33) { break 1; }
f2851($l1, $l2);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l9 = unpack('V', $__astroPHP_M, $t34)[1];
} while (false);
do {
$t35 = ($l2 === 0);
if ($t35) { break 1; }
__copy($__astroPHP_M, $l9, $l3, $l2);
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l2) & 0xFFFFFFFF;
$t37 = $l1 + 4; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l3 = ($l4 + 1) & 0xFFFFFFFF;
do {
$t39 = ($l10 + 4294967204) & 0xFFFFFFFF;
if ($t39 === 0) { break 6; } elseif ($t39 === 1) { break 4; } elseif ($t39 === 2) { break 4; } elseif ($t39 === 3) { break 4; } elseif ($t39 === 4) { break 1; } else { break 3; }
} while (false);
$l5 = $l6;
} while (false);
$t40 = $l0 + 56; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 15; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
f1299($l0, ord($__astroPHP_M[$t42]), $l4, ($l2 - $l4) & 0xFFFFFFFF);
break 9;
} while (false);
$t44 = ($l10 === 13);
if ($t44) { break 2; }
} while (false);
do {
$t45 = $l3; if ($t45 < 0 || $t45 + 2 > $__astroPHP_N) __oob($t45);
$l10 = (ord($__astroPHP_M[$t45]) | (ord($__astroPHP_M[$t45 + 1]) << 8));
$t46 = ($l10 !== 48575);
if ($t46) { break 1; }
$t47 = $l0 + 75; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = (ord($__astroPHP_M[$t47])) & 1;
if ($t48) { break 4; }
} while (false);
$l9 = $l10 >> (8 & 31);
do {
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((((unpack('V', $__astroPHP_M, $t49)[1]) - $l2) & 0xFFFFFFFF) > 2);
if ($t50) { break 1; }
f2851($l1, 3);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = unpack('V', $__astroPHP_M, $t51)[1];
} while (false);
$t52 = $l2 + 2; $t53 = $l9; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l2 + 1; $t55 = $l10; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l2; $t57 = 239; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$l10 = 3;
break 4;
} while (false);
$t58 = $l0 + 52; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l3 === (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 5; }
do {
$t60 = $l3; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$t61 = ((ord($__astroPHP_M[$t60])) !== 10);
if ($t61) { break 1; }
$l4 = $l3;
break 6;
} while (false);
do {
$t62 = $l1 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l2 !== (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
f2856($l1);
$t64 = $l1 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l2 = unpack('V', $__astroPHP_M, $t64)[1];
} while (false);
$t65 = $l2; $t66 = 10; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l1 + 4; $t69 = ((unpack('V', $__astroPHP_M, $t67)[1]) + 1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 5;
} while (false);
$t70 = $l0 + 56; $t71 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
f532($l0, $l1, 1, ($l7 + 15) & 0xFFFFFFFF);
$t72 = $l0 + 56; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l10 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = (__s32((($l10 - $l3) & 0xFFFFFFFF)) <= __s32(4294967295));
if ($t73) { break 3; }
$l4 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l3 = $l10;
break 4;
} while (false);
do {
$t74 = $l1 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ((((unpack('V', $__astroPHP_M, $t74)[1]) - $l2) & 0xFFFFFFFF) > 6);
if ($t75) { break 1; }
f2851($l1, 7);
$t76 = $l1 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = unpack('V', $__astroPHP_M, $t76)[1];
} while (false);
$t77 = 0 + 1067258; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l2 + 3; $t79 = unpack('V', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = 0 + 1067255; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2; $t82 = unpack('V', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l10 = 7;
} while (false);
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l1 + 4; $t85 = ((unpack('V', $__astroPHP_M, $t83)[1]) + $l10) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l3 = ($l4 + 3) & 0xFFFFFFFF;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
f2953(1067292, 48, 1067340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1304($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$l2 = ($l2 - $l4) & 0xFFFFFFFF;
$l5 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t1 = $l1 + 216; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f531($l3, (($l5 > 16)) ? $l5 : 16, unpack('V', $__astroPHP_M, $t1)[1]);
do {
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ((((unpack('V', $__astroPHP_M, $t2)[1]) - $l1) & 0xFFFFFFFF) >= $l2);
if ($t4) { break 1; }
f2851($l3, $l2);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
__copy($__astroPHP_M, $l1, $l4, $l2);
} while (false);
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l3 + 4; $t12 = ((unpack('V', $__astroPHP_M, $t10)[1]) + $l2) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1305($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 60; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$l3 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t2 = ($l1 >= $l3);
if ($t2) { break 1; }
$t3 = $l0 + 52; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t4 = ($l6 === $l4);
if ($t4) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t5 = $l6; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (ord($__astroPHP_M[$t5])) + 1085440; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) === 0);
if ($t7) { continue 1; }
break;
}
$l4 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = ($l4 === 32);
if ($t8) { break 4; }
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l6;
$t9 = $l5; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (ord($__astroPHP_M[$t9])) + 1085440; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l4 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$s0 = (($l4 > $l2)) ? 4294967207 : 0;
return $s0;
} while (false);
$l3 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1306($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = f514($l0);
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t3 = ($l2 >= $l3);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t5 = ($l6 === $l4);
if ($t5) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t6 = $l6; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$t7 = $l6 + 1084928; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 4;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t11 = ($l5 !== 32);
if ($t11) { break 1; }
$l3 = $l7;
continue 3;
} while (false);
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
$t13 = $l6 + 1084928; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t15 = $l0 + 56; $t16 = ($l3 + $l5) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = ($l6 !== 60);
if ($t17) { break 1; }
$t18 = f621($l1);
$l5 = $t18;
$t19 = (($l5 & 1) === 0);
if ($t19) { break 1; }
$l5 = $l5 >> (16 & 31);
$t20 = ((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t20) { break 1; }
$l5 = (($l5 & 255) + 4294967263) & 0xFFFFFFFF;
$t21 = ($l5 > 29);
if ($t21) { continue 2; }
$t22 = ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 536887297) === 0);
if ($t22) { continue 2; }
} while (false);
break;
}
return 167;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1307($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f142();
$t0 = f138($l0, 4);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1308($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 540; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2790(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 184; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 180; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 304; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 308; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f2784(($l1 + 8) & 0xFFFFFFFF, $l4, $l3, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f399(unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1], 1067404, 5);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
f773(($l0 + 320) & 0xFFFFFFFF);
$t14 = f1309($l4, $l3);
$l2 = $t14;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1309($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1079607, 21);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1310($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f767($l2, $l1);
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 296; $t3 = unpack('P', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 288; $t5 = $l10; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
f1112($l2, $l1);
$t6 = $l1 + 553; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 553; $t8 = (ord($__astroPHP_M[$t6])) | 128; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
f1150(($l2 + 48) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 64; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
$t15 = $l1 + 540; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f2791(unpack('V', $__astroPHP_M, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l1 + 536; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l1 + 232; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 0);
if ($t21) { break 1; }
f1311($l1, ($l2 + 32) & 0xFFFFFFFF);
} while (false);
$l3 = 4;
$t22 = $l1 + 184; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t23 = $l1 + 180; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 308; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l8 = unpack('V', $__astroPHP_M, $t25)[1];
do {
do {
$t26 = ($l4 === 0);
if ($t26) { break 1; }
do {
$t27 = $l7 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l9 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l5 > $l3);
if ($t29) { break 1; }
$l3 = (($l3 - $l5) & 0xFFFFFFFF) & 4294967292;
$t30 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l3 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l9 + 16; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = f2853($l7, 4, $l5);
$l3 = $t34;
$t35 = ($l3 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l2 + 92; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 88; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 84; $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 80; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
f497(($l2 + 80) & 0xFFFFFFFF, $l6, ($l6 + $l5) & 0xFFFFFFFF, $l2);
$t44 = $l0 + 4; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = 0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 32; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l0 + 68; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l2 + 40; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 76; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 304; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l2 + 80; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l2 + 88; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 24; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l2; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 32; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l2 + 8; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 40; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l2 + 16; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 48; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 540; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l0 + 84; $t74 = 4294967295; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l0 + 92; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 56; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l0 + 60; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l2 + 48; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l0 + 52; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1311($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 232; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 232; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 224; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 228; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 224; $t6 = 68719476736; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$l3 = __mul32($l3, 96);
$t7 = $l2 + 28; $t8 = ($l5 + $l3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 24; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 16; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l2 + 52) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = ($l3 === 0);
if ($t15) { break 2; }
$l7 = ($l5 + 96) & 0xFFFFFFFF;
$t16 = $l2 + 20; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l8 === 4294967295);
if ($t19) { break 2; }
$t20 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 48; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 24; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 40; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l5 + 16; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 32; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
__copy($__astroPHP_M, $l6, ($l5 + 36) & 0xFFFFFFFF, 60);
f348($l0, ($l2 + 32) & 0xFFFFFFFF);
$t29 = $l0 + 553; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l5 = ord($__astroPHP_M[$t29]);
$t30 = $l0 + 553; $t31 = $l5 | 4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
f285(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
$t32 = $l2 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l9 = ord($__astroPHP_M[$t33]);
$t34 = $l0 + 553; $t35 = $l5; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
do {
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l4 >= (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
f2604($l2, $l1);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l5 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l4 >= $l5);
if ($t39) { break 4; }
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = ((unpack('V', $__astroPHP_M, $t40)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = $l5 + 4; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5; $t44 = $l9; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
} while (false);
$l3 = ($l3 + 4294967200) & 0xFFFFFFFF;
$l5 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1318(($l2 + 16) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
f2967($l4, $l5, 1067412);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1312($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 308; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroPHP_M, $t0)[1])) > __s32(4294967295));
if ($t1) { break 1; }
$t2 = f1313();
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1313() {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069014, 33);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1314($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$l2 = 0;
$t0 = f2563($l0);
$l2 = ($t0) ? 65 : 1;
$t1 = f2793($l0);
$l2 = ($t1) ? ($l2 | 4) : $l2;
do {
do {
$t2 = $l1 & 256;
if ($t2) { break 1; }
$t3 = f2789($l0);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l2 = $l2 | 8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1315($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 252; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 256; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 264; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 40; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 32; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 28; $t9 = ((($l2 + $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 24; $t11 = ($l2 + 8) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 16; $t13 = ($l4 ^ -1) & -9187201950435737472; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l0 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f1316(($l1 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 0);
if ($t15) { break 2; }
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 2; }
$t18 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = f1317(unpack('V', $__astroPHP_M, $t18)[1], unpack('V', $__astroPHP_M, $t19)[1]);
f306($l0, $t20);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1316($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 4294967260) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l6 = unpack('P', $__astroPHP_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t5 = ($l6 !== 0);
if ($t5) { break 2; }
$t6 = $l1 + 16; $t7 = ($l3 + 4294967044) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t8 = $l1 + 8; $t9 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l6 = ((unpack('P', $__astroPHP_M, $t10)[1]) ^ -1) & -9187201950435737472;
$t11 = $l1; $t12 = $l6; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$l3 = ($l3 + 4294967008) & 0xFFFFFFFF;
$l4 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 24; $t14 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; $t16 = (__add64($l6, -1)) & $l6; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$l1 = ($l3 + (__mul32(((((__ctz64($l6)) & 0xFFFFFFFF)) >> (3 & 31)), 4294967260))) & 0xFFFFFFFF;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
} while (false);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1317($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1072893, 36);
$t1 = f2633($t0, 1072929, 136);
$t2 = f2628($t1, $l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1318($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = __divu((((unpack('V', $__astroPHP_M, $t3)[1]) - $l2) & 0xFFFFFFFF), 96);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

