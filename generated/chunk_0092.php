<?php
namespace AstroPHP\Internal\Generated;
function f2684($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
$t0 = 0 + 1102624; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 40; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = 0 + 1102616; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 32; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$l4 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1);
if ($t7) { break 2; }
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 48; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
f2687($l1);
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = f2620(($l2 + 32) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 3; }
do {
do {
do {
do {
do {
do {
$l8 = ((((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5) + 4294967196) & 0xFFFFFFFF;
$t15 = ($l8 > 21);
if ($t15) { break 1; }
$t16 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 2523689) === 0);
if ($t16) { break 1; }
$t17 = ($l5 + 4294967179) & 0xFFFFFFFF;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 3; } else { break 5; }
} while (false);
$t18 = $l1 + 28; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
f2688(($l2 + 16) & 0xFFFFFFFF, $l1, $l6, $l7);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 52; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l2 + 72; $t23 = 14; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 64; $t25 = 14; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 60; $t27 = 1103404; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 68; $t29 = ($l2 + 52) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1058936, ($l2 + 60) & 0xFFFFFFFF);
$t30 = f2632(($l2 + 76) & 0xFFFFFFFF);
$t31 = f2628($t30, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t31;
f2611(($l2 + 60) & 0xFFFFFFFF, 1102940, 8, 1103412, 2);
$t32 = $l2 + 92; $t33 = 121; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 88; $t35 = ($l2 + 60) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1049555, ($l2 + 88) & 0xFFFFFFFF);
f1769(($l2 + 60) & 0xFFFFFFFF);
$t36 = f2765($l5, ($l2 + 76) & 0xFFFFFFFF);
$l5 = $t36;
break 9;
} while (false);
$t37 = f2620(($l2 + 32) & 0xFFFFFFFF, 1102924);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
$t39 = $l1 + 28; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = f2690(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t40;
break 8;
} while (false);
$t41 = f2620(($l2 + 32) & 0xFFFFFFFF, 1102928);
$t42 = $t41;
if ($t42) { break 3; }
$l3 = 1;
} while (false);
$l4 = 1;
} while (false);
$t43 = f2691(($l2 + 32) & 0xFFFFFFFF, $l5);
continue 2;
} while (false);
break;
}
$t44 = $l1 + 28; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l5 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = f2690(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t45;
break 3;
} while (false);
$t46 = $l0 + 2; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l0 + 1; $t49 = $l4; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l0; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
break 3;
} while (false);
$t52 = $l1 + 28; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l5 = unpack('V', $__astroPHP_M, $t52)[1];
f2688(($l2 + 8) & 0xFFFFFFFF, $l1, $l6, $l7);
$t53 = $l2 + 8; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 88; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l2 + 72; $t57 = 14; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 64; $t59 = 14; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 60; $t61 = 1103404; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 68; $t63 = ($l2 + 88) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1058964, ($l2 + 60) & 0xFFFFFFFF);
$t64 = f2632(($l2 + 76) & 0xFFFFFFFF);
$t65 = f2628($t64, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$t66 = f2633($t65, 1103546, 25);
$l5 = $t66;
} while (false);
$t67 = $l0; $t68 = 1; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l0 + 4; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
f2692(($l2 + 32) & 0xFFFFFFFF);
f2662($l1);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2685($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 76; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 68; $t5 = 17179869184; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = 0 + 1102624; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 88; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = 0 + 1102616; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 80; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = f2629(4);
$l5 = $t12;
$t13 = $l5; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 40; $t16 = 1; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l2 + 36; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 32; $t20 = 1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l6 = ($l1 + 28) & 0xFFFFFFFF;
$l7 = 0;
$l5 = 0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l7;
$l10 = $l9 ^ 4294967295;
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 24; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) !== 1);
if ($t22) { break 4; }
do {
$t23 = (($l5 & 1) === 0);
if ($t23) { break 1; }
$l5 = 0;
break 8;
} while (false);
$l5 = 0;
$l7 = 0;
do {
$t24 = $l2 + 28; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l11 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l11 + 4294967205) & 0xFFFFFFFF;
if ($t25 === 0) { break 4; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 9; } else { break 1; }
} while (false);
do {
do {
do {
$t26 = $l10 & ((int)(($l11 === 124)));
if ($t26) { break 1; }
$t27 = ((($l9 | ((int)(($l11 !== 41)))) & 1) === 0);
if ($t27) { break 2; }
$t28 = ((($l9 | ((int)(($l11 !== 40)))) & 1) === 0);
if ($t28) { break 3; }
break 10;
} while (false);
$t29 = $l2 + 44; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l11 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l2 + 40; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l11 >= (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 8; }
$t32 = $l2 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = ((unpack('V', $__astroPHP_M, $t32)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t33 = $l11; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l11; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + 1) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 8;
} while (false);
do {
$t36 = $l2 + 44; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l2 + 40; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l5 >= (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l2 + 36; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = (((unpack('V', $__astroPHP_M, $t39)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
$l7 = 0;
$t42 = $l2 + 44; $t43 = ($l5 - ((int)(($l5 !== 0)))) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l5 = 0;
break 9;
} while (false);
f2687($l1);
$t44 = $l2 + 44; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l7 = ((unpack('V', $__astroPHP_M, $t44)[1]) + 1) & 0xFFFFFFFF;
$t45 = $l2 + 44; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 40; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$l11 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t48 = ($l5 > $l7);
if ($t48) { break 2; }
do {
$t49 = $l2 + 32; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ($l5 !== (unpack('V', $__astroPHP_M, $t49)[1]));
if ($t50) { break 1; }
f1328(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$t51 = $l2 + 36; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = (((unpack('V', $__astroPHP_M, $t51)[1]) + $l11) & 0xFFFFFFFF); $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t54 = $l2 + 40; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t56 = $l2 + 44; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l7 = unpack('V', $__astroPHP_M, $t56)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
$t57 = f2694($l1, 63, 58);
$t58 = $t57;
if ($t58) { continue 1; }
$t59 = f2694($l1, 63, 61);
$t60 = $t59;
if ($t60) { continue 1; }
$t61 = f2694($l1, 63, 33);
$t62 = $t61;
if ($t62) { continue 1; }
$t63 = f2695($l1, 63, 60, 61);
$t64 = $t63;
if ($t64) { continue 1; }
$t65 = f2695($l1, 63, 60, 33);
$t66 = $t65;
if ($t66) { continue 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t67 = f2694($l1, 63, 60);
$t68 = ($t67 === 0);
if ($t68) { continue 1; }
$t69 = $l1 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l12 = unpack('V', $__astroPHP_M, $t69)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
$t70 = $l2 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) !== 1);
if ($t71) { break 2; }
$t72 = $l2 + 20; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) === 62);
if ($t73) { break 2; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l13 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = f2674($l1, 62);
$t76 = ($t75 === 0);
if ($t76) { continue 1; }
f2688(($l2 + 8) & 0xFFFFFFFF, $l1, $l12, $l13);
$t77 = $l2 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l14 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l2 + 100; $t79 = $l14; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l15 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 96; $t82 = $l15; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 44; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l2 + 124; $t85 = ((unpack('V', $__astroPHP_M, $t83)[1]) + 1) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 36; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l11 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l2 + 40; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 120; $t89 = ($l11 + (((unpack('V', $__astroPHP_M, $t87)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 116; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
f2737(($l2 + 104) & 0xFFFFFFFF, ($l2 + 116) & 0xFFFFFFFF);
$t92 = $l2 + 72; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l16 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l2 + 76; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l17 = unpack('V', $__astroPHP_M, $t93)[1];
$l18 = __mul32($l17, 28);
$l19 = ($l16 + $l18) & 0xFFFFFFFF;
$t94 = $l2 + 112; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l20 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l2 + 108; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l21 = unpack('V', $__astroPHP_M, $t95)[1];
$l22 = $l16;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l23 = $l22;
$t96 = ($l23 === $l19);
if ($t96) { break 2; }
$l22 = ($l23 + 28) & 0xFFFFFFFF;
$t97 = f2670(($l23 + 12) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$t98 = ($t97 === 0);
if ($t98) { continue 1; }
$t99 = $l23 + 8; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l11 = unpack('V', $__astroPHP_M, $t99)[1];
$l24 = (((($l11 < $l20)) ? $l11 : $l20) + 1) & 0xFFFFFFFF;
$t100 = $l23 + 4; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l11 = unpack('V', $__astroPHP_M, $t100)[1];
$l7 = $l21;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l24 = ($l24 + 4294967295) & 0xFFFFFFFF;
$t101 = ($l24 === 0);
if ($t101) { break 4; }
$t102 = $l7; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l25 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l11; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l26 = unpack('V', $__astroPHP_M, $t103)[1];
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t104 = ($l26 !== $l25);
if ($t104) { continue 2; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t105 = $l2 + 68; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = ($l17 !== (unpack('V', $__astroPHP_M, $t105)[1]));
if ($t106) { break 1; }
f2738(($l2 + 68) & 0xFFFFFFFF);
$t107 = $l2 + 72; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l16 = unpack('V', $__astroPHP_M, $t107)[1];
} while (false);
$l11 = ($l16 + $l18) & 0xFFFFFFFF;
$t108 = $l2 + 112; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = $l11 + 8; $t110 = unpack('V', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 104; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$t112 = $l11; $t113 = unpack('P', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = $l11 + 24; $t115 = $l13; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l11 + 20; $t117 = $l12; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l11 + 16; $t119 = $l14; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l11 + 12; $t121 = $l15; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2 + 76; $t123 = ($l17 + 1) & 0xFFFFFFFF; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = f2739(($l2 + 80) & 0xFFFFFFFF, $l15, $l14);
continue 2;
} while (false);
break;
}
$t125 = f2629(16);
$l7 = $t125;
$t126 = $l23 + 20; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$l27 = unpack('P', $__astroPHP_M, $t126)[1];
$t127 = $l7 + 12; $t128 = $l13; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l7 + 8; $t130 = $l12; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l7; $t132 = $l27; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
f1815(($l2 + 104) & 0xFFFFFFFF);
f1815(($l2 + 32) & 0xFFFFFFFF);
f2663(($l2 + 80) & 0xFFFFFFFF);
$l11 = 0;
$l5 = 2;
$l9 = 2;
break 4;
} while (false);
$l5 = 1;
break 5;
} while (false);
$l7 = 1;
break 5;
} while (false);
$t133 = $l2 + 92; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l5 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l2 + 88; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l7 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l2 + 84; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l9 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l2 + 80; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l11 = unpack('V', $__astroPHP_M, $t136)[1];
f1815(($l2 + 32) & 0xFFFFFFFF);
} while (false);
f2740(($l2 + 68) & 0xFFFFFFFF);
f2741(($l2 + 68) & 0xFFFFFFFF);
do {
do {
do {
do {
$t137 = ($l11 === 0);
if ($t137) { break 1; }
$t138 = $l1 + 44; $t139 = $l8; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l1 + 48; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$t141 = $l1 + 49; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$t142 = $l1 + 50; $t143 = (((ord($__astroPHP_M[$t140])) | (ord($__astroPHP_M[$t141]))) | ((int)(($l5 !== 0)))) & 1; if ($t142 < 0 || $t142 + 1 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255);
f2663($l6);
$t144 = $l1 + 40; $t145 = $l5; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l1 + 36; $t147 = $l7; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l1 + 32; $t149 = $l9; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l1 + 28; $t151 = $l11; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$l11 = ($l1 + 56) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = ($l1 + 56) & 0xFFFFFFFF;
$t152 = ($l9 === 4294967295);
if ($t152) { break 1; }
$t153 = $l2 + 120; $t154 = $l7; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l2 + 116; $t156 = $l9; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l2 + 124; $t158 = $l5; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l2 + 40; $t160 = $l11; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l2 + 36; $t162 = ($l7 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l2 + 32; $t164 = $l7; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
f2742(($l2 + 80) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t165 = $l2 + 108; $t166 = 14; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l2 + 104; $t168 = 1103404; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1057878, ($l2 + 104) & 0xFFFFFFFF);
$t169 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t170 = f2630($t169, ($l2 + 80) & 0xFFFFFFFF);
$t171 = f2633($t170, 1104687, 49);
$l5 = $t171;
f2666(($l2 + 116) & 0xFFFFFFFF);
$t172 = $l0; $t173 = $l5; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
break 2;
} while (false);
$t174 = $l1 + 24; $t175 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l1 + 20; $t177 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
do {
$t178 = $l1 + 44; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$t179 = ((unpack('V', $__astroPHP_M, $t178)[1]) !== 4294967295);
if ($t179) { break 1; }
$t180 = $l11; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l5 = unpack('V', $__astroPHP_M, $t180)[1];
$t181 = $l2 + 84; $t182 = 14; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 80; $t184 = 1103404; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1057747, ($l2 + 80) & 0xFFFFFFFF);
$t185 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t186 = f2628($t185, $l5, $l5);
$t187 = f2633($t186, 1104307, 54);
$t188 = $l0; $t189 = $t187; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
break 2;
} while (false);
f2697(($l2 + 32) & 0xFFFFFFFF, $l1);
$t190 = $l2 + 32; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$l11 = unpack('V', $__astroPHP_M, $t190)[1];
do {
$t191 = $l2 + 40; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$l5 = unpack('V', $__astroPHP_M, $t191)[1];
$t192 = $l5;
if ($t192) { break 1; }
$t193 = $l0; $t194 = $l11; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
break 2;
} while (false);
$t195 = $l2 + 44; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
$t196 = $l2 + 56; $t197 = unpack('P', $__astroPHP_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroPHP_N) __oob($t196);
__st64($__astroPHP_M, $t196, $t197);
$t198 = $l2 + 52; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l2 + 64; $t200 = unpack('V', $__astroPHP_M, $t198)[1]; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l2 + 36; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l10 = unpack('V', $__astroPHP_M, $t201)[1];
f2686($l2, $l1);
$t202 = $l1 + 56; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$l7 = unpack('V', $__astroPHP_M, $t202)[1];
$t203 = $l1 + 24; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l9 = unpack('V', $__astroPHP_M, $t203)[1];
do {
$t204 = $l2; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$t205 = unpack('V', $__astroPHP_M, $t204)[1];
if ($t205) { break 1; }
$t206 = $l2 + 64; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = $l0 + 28; $t208 = unpack('V', $__astroPHP_M, $t206)[1]; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l2 + 56; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
$t210 = $l0 + 20; $t211 = unpack('P', $__astroPHP_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
__st64($__astroPHP_M, $t210, $t211);
$t212 = $l0 + 12; $t213 = $l10; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255); $__astroPHP_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroPHP_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroPHP_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l0 + 8; $t215 = $l11; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l0 + 4; $t217 = ($l7 + $l9) & 0xFFFFFFFF; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l0; $t219 = ($l7 + $l3) & 0xFFFFFFFF; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 3;
} while (false);
$t220 = $l2 + 84; $t221 = 14; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255); $__astroPHP_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroPHP_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroPHP_M[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l2 + 80; $t223 = 1103404; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1058154, ($l2 + 80) & 0xFFFFFFFF);
$t224 = f2632(($l2 + 32) & 0xFFFFFFFF);
$l5 = ($l7 + $l9) & 0xFFFFFFFF;
$t225 = f2628($t224, $l5, $l5);
$t226 = f2633($t225, 1104250, 57);
$t227 = $l0; $t228 = $t226; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
} while (false);
$l5 = 0;
} while (false);
$t229 = $l0 + 16; $t230 = $l5; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
f2661($l1);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$l7 = 0;
break 2;
} while (false);
$l7 = $l9;
} while (false);
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2686($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2758(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2687($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 >= (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 20; $t4 = ($l1 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 24; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2688($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = ($l3 < $l2);
if ($t2) { break 1; }
$t3 = ($l3 > $l4);
if ($t3) { break 1; }
do {
$t4 = ($l2 === $l4);
if ($t4) { break 1; }
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = (($l1 + $l2) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (__s32((__s8_32(ord($__astroPHP_M[$t6])))) <= __s32(4294967231));
if ($t7) { break 3; }
} while (false);
$t8 = ($l3 === $l4);
if ($t8) { break 1; }
$t9 = (($l1 + $l3) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (__s32((__s8_32(ord($__astroPHP_M[$t9])))) <= __s32(4294967231));
if ($t10) { break 2; }
} while (false);
$t11 = $l0 + 4; $t12 = ($l3 - $l2) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l1 + $l2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2984($l1, $l4, $l2, $l3, 1103292);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2689($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
f2667($l0, $l1, $l2 >> (1 & 31));
return;
} while (false);
f2944($l0, $l1, $l2);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2690($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1103404; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1059126, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1103809, 58);
$l1 = $t6;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2691($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 16; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l3 = ($l0 + 16) & 0xFFFFFFFF;
$t2 = f2621($l3, ($l2 + 16) & 0xFFFFFFFF);
$l9 = $t2;
$t3 = $l2 + 20; $t4 = ($l2 + 16) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
f2644($l0, 1, $l3);
$t5 = $l2 + 28; $t6 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = ($l2 + 20) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f2760(($l2 + 8) & 0xFFFFFFFF, $l0, $l9, ($l2 + 24) & 0xFFFFFFFF, 1102568);
do {
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 !== 1);
if ($t10) { break 1; }
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$t13 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l7 = ord($__astroPHP_M[$t13]);
$l8 = ((__shru64($l9, 25)) & 0xFFFFFFFF);
$t14 = $l6; $t15 = $l8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((($l4 + ((unpack('V', $__astroPHP_M, $t16)[1]) & (($l5 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 12; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 8; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) - ($l7 & 1)) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (((($l4 - (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return ($l3 ^ 4294967295) & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2692($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2646($l0, $l0, 4, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2693($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = f2674($l1, 94);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t3 = f2674($l1, 36);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t5 = f2694($l1, 92, 98);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
$t7 = f2694($l1, 92, 66);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$l4 = 3;
break 2;
} while (false);
do {
do {
$t9 = f2695($l1, 40, 63, 61);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t11 = f2695($l1, 40, 63, 33);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t13 = f2696($l1, 61);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
$t15 = f2696($l1, 33);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$l4 = 3;
break 2;
} while (false);
$t17 = $l0; $t18 = 255; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
break 4;
} while (false);
f2697(($l2 + 8) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
do {
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l6;
if ($t21) { break 1; }
$t22 = $l0; $t23 = 254; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 4;
} while (false);
$t26 = $l2 + 20; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 32; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l2 + 28; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 40; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = f2674($l1, 41);
$l8 = $t33;
$t34 = $l1 + 56; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l9 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 24; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l10 = ($l9 + (unpack('V', $__astroPHP_M, $t35)[1])) & 0xFFFFFFFF;
$l3 = ($l9 + $l3) & 0xFFFFFFFF;
do {
$t36 = $l8;
if ($t36) { break 1; }
$t37 = f2698($l3, $l10, 1103020, 20);
$l1 = $t37;
$t38 = $l0; $t39 = 254; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 4;
} while (false);
do {
do {
$t42 = $l1 + 52; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l9 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l9 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l8 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l8 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = ($l1 < 36);
if ($t45) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t46 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l1 < (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
$t48 = $l8 + 16; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = f2853($l9, 4, 36);
$l1 = $t50;
$t51 = ($l1 === 0);
if ($t51) { break 3; }
} while (false);
$t52 = $l1 + 16; $t53 = $l6; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 12; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 8; $t57 = $l5; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; $t59 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1; $t61 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 32; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 20; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l2 + 40; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 28; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 32; $t69 = $l4; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = 1; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
break 3;
} while (false);
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l6 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l1 + 56; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
do {
do {
$t76 = $l1 + 52; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l9 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l9 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l8 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l8 + 16; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l1 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l1 < 12);
if ($t79) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t80 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l1 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
$t82 = $l8 + 16; $t83 = $l1; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 2;
} while (false);
$t84 = f2853($l9, 4, 12);
$l1 = $t84;
$t85 = ($l1 === 0);
if ($t85) { break 2; }
} while (false);
$t86 = $l1 + 8; $t87 = $l4; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l1 + 4; $t89 = ($l5 + $l6) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1; $t91 = ($l5 + $l3) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 4; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0; $t95 = 0; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2694($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 0;
f2758(($l3 + 8) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== $l1);
if ($t3) { break 1; }
f2758($l3, $l0, 1);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== $l2);
if ($t7) { break 1; }
f2687($l0);
f2687($l0);
$l4 = 1;
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2695($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$l5 = 0;
f2758(($l4 + 24) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l4 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== $l1);
if ($t3) { break 1; }
f2758(($l4 + 16) & 0xFFFFFFFF, $l0, 1);
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l4 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== $l2);
if ($t7) { break 1; }
f2758(($l4 + 8) & 0xFFFFFFFF, $l0, 2);
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== $l3);
if ($t11) { break 1; }
f2687($l0);
f2687($l0);
f2687($l0);
$l5 = 1;
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2696($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
f2758(($l2 + 24) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l2 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 40);
if ($t3) { break 1; }
f2758(($l2 + 16) & 0xFFFFFFFF, $l0, 1);
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 63);
if ($t7) { break 1; }
f2758(($l2 + 8) & 0xFFFFFFFF, $l0, 2);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== 60);
if ($t11) { break 1; }
f2758($l2, $l0, 3);
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) !== 1);
if ($t13) { break 1; }
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== $l1);
if ($t15) { break 1; }
f2687($l0);
f2687($l0);
f2687($l0);
f2687($l0);
$l3 = 1;
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

