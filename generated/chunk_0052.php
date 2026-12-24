<?php
namespace AstroPHP\Internal\Generated;
function f1415($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l6 = ($__astroPHP_G0 - 1504) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
$l8 = (0 - $l3) & 0xFFFFFFFF;
$l9 = ($l6 + 1328) & 0xFFFFFFFF;
$l10 = 6;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t0 = ((($l8 + $l10) & 0xFFFFFFFF) !== 6);
if ($t0) { break 1; }
$l7 = 0;
break 3;
} while (false);
do {
do {
do {
$t1 = (((($l2 + $l10) & 0xFFFFFFFF) + 4294967290) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l11 = ord($__astroPHP_M[$t1]);
$t2 = ($l11 === 45);
if ($t2) { break 1; }
$l7 = 0;
do {
$t3 = ($l11 + 4294967173) & 0xFFFFFFFF;
if ($t3 === 0) { break 6; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 6; } else { break 1; }
} while (false);
$t4 = ($l11 !== 60);
if ($t4) { break 2; }
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t5 = ($l7 === 3);
if ($t5) { break 2; }
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l12 = ($l10 + 4294967291) & 0xFFFFFFFF;
f522(($l6 + 24) & 0xFFFFFFFF, $l2, $l3, $l12, 1080316);
$t6 = $l6 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l13 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l6 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l14 = unpack('V', $__astroPHP_M, $t7)[1];
$l15 = 0;
$t8 = $l6 + 616; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 608; $t11 = 17179869184; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$l16 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l7 = 1;
$l11 = 0;
$l17 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l18 = $l7;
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
$t12 = ($l11 >= $l14);
if ($t12) { break 1; }
$t13 = (($l13 + $l11) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l8 = ord($__astroPHP_M[$t13]);
$t14 = $l6 + 32; $t15 = $l8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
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
$t16 = $l15 & 255;
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 3; } elseif ($t16 === 3) { break 4; } elseif ($t16 === 4) { break 5; } elseif ($t16 === 5) { break 6; } elseif ($t16 === 6) { break 7; } elseif ($t16 === 7) { break 8; } elseif ($t16 === 8) { break 9; } else { break 1; }
} while (false);
$l7 = 1;
$l15 = 0;
do {
do {
$t17 = ($l8 + 4294967263) & 0xFFFFFFFF;
if ($t17 === 0) { break 57; } elseif ($t17 === 1) { break 12; } elseif ($t17 === 2) { break 48; } elseif ($t17 === 3) { break 48; } elseif ($t17 === 4) { break 57; } elseif ($t17 === 5) { break 57; } elseif ($t17 === 6) { break 2; } elseif ($t17 === 7) { break 57; } elseif ($t17 === 8) { break 49; } elseif ($t17 === 9) { break 57; } elseif ($t17 === 10) { break 57; } elseif ($t17 === 11) { break 57; } elseif ($t17 === 12) { break 11; } elseif ($t17 === 13) { break 48; } elseif ($t17 === 14) { break 15; } elseif ($t17 === 15) { break 48; } elseif ($t17 === 16) { break 48; } elseif ($t17 === 17) { break 48; } elseif ($t17 === 18) { break 48; } elseif ($t17 === 19) { break 48; } elseif ($t17 === 20) { break 48; } elseif ($t17 === 21) { break 48; } elseif ($t17 === 22) { break 48; } elseif ($t17 === 23) { break 48; } elseif ($t17 === 24) { break 48; } elseif ($t17 === 25) { break 57; } elseif ($t17 === 26) { break 57; } elseif ($t17 === 27) { break 57; } elseif ($t17 === 28) { break 57; } elseif ($t17 === 29) { break 57; } elseif ($t17 === 30) { break 57; } else { break 1; }
} while (false);
do {
$t18 = ($l8 + 4294967205) & 0xFFFFFFFF;
if ($t18 === 0) { break 57; } elseif ($t18 === 1) { break 48; } elseif ($t18 === 2) { break 49; } elseif ($t18 === 3) { break 57; } elseif ($t18 === 4) { break 48; } elseif ($t18 === 5) { break 13; } else { break 1; }
} while (false);
$t19 = ((($l8 + 4294967173) & 0xFFFFFFFF) < 4);
if ($t19) { break 56; }
$t20 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t20 === 0) { break 56; } elseif ($t20 === 1) { break 47; } elseif ($t20 === 2) { break 47; } elseif ($t20 === 3) { break 56; } else { break 47; }
} while (false);
$l17 = 0;
break 54;
} while (false);
$l7 = 1;
$l15 = $l17;
do {
$t21 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t21 === 0) { break 55; } elseif ($t21 === 1) { break 45; } elseif ($t21 === 2) { break 45; } elseif ($t21 === 3) { break 55; } else { break 1; }
} while (false);
$t22 = ($l8 === 92);
if ($t22) { break 13; }
$t23 = ($l8 !== 39);
if ($t23) { break 44; }
break 51;
} while (false);
$l7 = 1;
$l15 = $l17;
do {
$t24 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t24 === 0) { break 54; } elseif ($t24 === 1) { break 49; } elseif ($t24 === 2) { break 49; } elseif ($t24 === 3) { break 54; } else { break 1; }
} while (false);
$t25 = ($l8 === 92);
if ($t25) { break 13; }
$t26 = ($l8 === 34);
if ($t26) { break 50; }
break 48;
} while (false);
do {
$t27 = ($l8 + 4294967204) & 0xFFFFFFFF;
if ($t27 === 0) { break 14; } elseif ($t27 === 1) { break 47; } elseif ($t27 === 2) { break 47; } elseif ($t27 === 3) { break 47; } elseif ($t27 === 4) { break 16; } else { break 1; }
} while (false);
$t28 = ($l8 === 36);
if ($t28) { break 14; }
break 46;
} while (false);
$l7 = 1;
$l15 = 4;
do {
do {
$t29 = ($l8 + 4294967263) & 0xFFFFFFFF;
if ($t29 === 0) { break 53; } elseif ($t29 === 1) { break 17; } elseif ($t29 === 2) { break 33; } elseif ($t29 === 3) { break 33; } elseif ($t29 === 4) { break 53; } elseif ($t29 === 5) { break 53; } elseif ($t29 === 6) { break 2; } elseif ($t29 === 7) { break 53; } elseif ($t29 === 8) { break 46; } elseif ($t29 === 9) { break 53; } elseif ($t29 === 10) { break 53; } elseif ($t29 === 11) { break 53; } elseif ($t29 === 12) { break 53; } elseif ($t29 === 13) { break 33; } elseif ($t29 === 14) { break 21; } elseif ($t29 === 15) { break 33; } elseif ($t29 === 16) { break 33; } elseif ($t29 === 17) { break 33; } elseif ($t29 === 18) { break 33; } elseif ($t29 === 19) { break 33; } elseif ($t29 === 20) { break 33; } elseif ($t29 === 21) { break 33; } elseif ($t29 === 22) { break 33; } elseif ($t29 === 23) { break 33; } elseif ($t29 === 24) { break 33; } elseif ($t29 === 25) { break 53; } elseif ($t29 === 26) { break 53; } elseif ($t29 === 27) { break 53; } elseif ($t29 === 28) { break 53; } elseif ($t29 === 29) { break 53; } elseif ($t29 === 30) { break 53; } else { break 1; }
} while (false);
do {
$t30 = ($l8 + 4294967205) & 0xFFFFFFFF;
if ($t30 === 0) { break 53; } elseif ($t30 === 1) { break 33; } elseif ($t30 === 2) { break 46; } elseif ($t30 === 3) { break 53; } elseif ($t30 === 4) { break 33; } elseif ($t30 === 5) { break 18; } else { break 1; }
} while (false);
do {
$t31 = ($l8 + 4294967173) & 0xFFFFFFFF;
if ($t31 === 0) { break 19; } elseif ($t31 === 1) { break 53; } elseif ($t31 === 2) { break 20; } elseif ($t31 === 3) { break 53; } else { break 1; }
} while (false);
$t32 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t32 === 0) { break 52; } elseif ($t32 === 1) { break 32; } elseif ($t32 === 2) { break 32; } elseif ($t32 === 3) { break 52; } else { break 32; }
} while (false);
$l17 = 4;
break 50;
} while (false);
$l7 = (int)(($l8 === 10));
$l15 = ($l7) ? $l17 : 5;
$l7 = $l7 | $l18;
break 50;
} while (false);
$l15 = 6;
$t33 = ($l8 !== 42);
if ($t33) { break 45; }
$l7 = ($l11 + 1) & 0xFFFFFFFF;
$t34 = ($l7 >= $l14);
if ($t34) { break 45; }
$t35 = (($l13 + $l7) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l8 = (int)(((ord($__astroPHP_M[$t35])) === 47));
$l11 = ($l8) ? $l7 : $l11;
$l15 = ($l8) ? $l17 : 6;
break 45;
} while (false);
$l7 = 1;
$l15 = $l17;
do {
$t36 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t36 === 0) { break 49; } elseif ($t36 === 1) { break 38; } elseif ($t36 === 2) { break 38; } elseif ($t36 === 3) { break 49; } else { break 1; }
} while (false);
$t37 = ($l8 + 4294967205) & 0xFFFFFFFF;
if ($t37 === 0) { break 36; } elseif ($t37 === 1) { break 17; } else { break 5; }
} while (false);
$l7 = 1;
$l15 = $l17;
do {
$t38 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t38 === 0) { break 48; } elseif ($t38 === 1) { break 36; } elseif ($t38 === 2) { break 36; } elseif ($t38 === 3) { break 48; } else { break 1; }
} while (false);
$t39 = ($l8 + 4294967204) & 0xFFFFFFFF;
if ($t39 === 0) { break 18; } elseif ($t39 === 1) { break 36; } else { break 35; }
} while (false);
$l8 = ($l11 + 2) & 0xFFFFFFFF;
$t40 = ($l8 >= $l14);
if ($t40) { break 46; }
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$t41 = ($l18 >= $l14);
if ($t41) { break 20; }
$t42 = (($l13 + $l18) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = ((ord($__astroPHP_M[$t42])) !== 45);
if ($t43) { break 46; }
$t44 = (($l13 + $l8) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ((ord($__astroPHP_M[$t44])) !== 45);
if ($t45) { break 46; }
f549(($l6 + 608) & 0xFFFFFFFF);
$l10 = ($l10 + $l11) & 0xFFFFFFFF;
$l15 = ($l10 + 4294967294) & 0xFFFFFFFF;
f746(($l6 + 16) & 0xFFFFFFFF, $l15, $l2, $l3);
$l18 = ($l10 + 4294967291) & 0xFFFFFFFF;
$l7 = 1;
$t46 = $l6 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l11 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l11;
if ($t47) { break 19; }
$l14 = $l15;
break 48;
} while (false);
$l17 = 0;
$l15 = 2;
break 45;
} while (false);
f1343(($l6 + 608) & 0xFFFFFFFF);
$l15 = 3;
break 44;
} while (false);
$t48 = ($l8 === 47);
if ($t48) { break 13; }
break 32;
} while (false);
$l19 = ($l11 + 1) & 0xFFFFFFFF;
$t49 = ($l19 < $l14);
if ($t49) { break 23; }
break 24;
} while (false);
$l15 = 1;
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t50 = ($l8 >= $l14);
if ($t50) { break 31; }
$l7 = $l18;
$l11 = $l8;
break 41;
} while (false);
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t51 = ($l8 >= $l14);
if ($t51) { break 35; }
$l15 = 2;
$l7 = $l18;
$l11 = $l8;
break 40;
} while (false);
$l7 = ($l11 + 1) & 0xFFFFFFFF;
$l11 = (($l7 < $l14)) ? $l7 : $l11;
break 33;
} while (false);
$l15 = 3;
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t52 = ($l8 >= $l14);
if ($t52) { break 34; }
$t53 = (($l13 + $l8) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t53])) !== 123);
if ($t54) { break 34; }
$t55 = $l6 + 616; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l11 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l11 === 0);
if ($t56) { break 13; }
$t57 = $l6 + 612; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l11 = ((((unpack('V', $__astroPHP_M, $t57)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t58 = ($l11 === 0);
if ($t58) { break 13; }
$l7 = 1;
$t59 = $l11; $t60 = 1; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l15 = 4;
$l11 = $l8;
break 38;
} while (false);
$t61 = $l6 + 616; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l7 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l7 === 0);
if ($t62) { break 29; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t63 = $l6 + 616; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = ($l7 === 0);
if ($t65) { break 29; }
$l7 = 0;
$l15 = 4;
break 37;
} while (false);
$l17 = 4;
$l15 = 2;
break 36;
} while (false);
f1343(($l6 + 608) & 0xFFFFFFFF);
$l15 = 3;
break 35;
} while (false);
$t66 = $l6 + 616; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l7 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l7 === 0);
if ($t67) { break 10; }
$t68 = $l6 + 612; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l8 = ((((unpack('V', $__astroPHP_M, $t68)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t69 = ($l8 === 0);
if ($t69) { break 10; }
$l7 = 1;
$t70 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l8; $t72 = ((unpack('V', $__astroPHP_M, $t70)[1]) + 1) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 34;
} while (false);
$t73 = $l6 + 616; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l7 === 0);
if ($t74) { break 10; }
$t75 = $l6 + 612; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l7 = ((((unpack('V', $__astroPHP_M, $t75)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t76 = ($l7 === 0);
if ($t76) { break 10; }
$t77 = $l7; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l8 = ((unpack('V', $__astroPHP_M, $t77)[1]) + 4294967295) & 0xFFFFFFFF;
$t78 = $l7; $t79 = $l8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l15 = ($l8) ? 4 : 3;
break 26;
} while (false);
$l19 = ($l11 + 1) & 0xFFFFFFFF;
$t80 = ($l19 < $l14);
if ($t80) { break 10; }
break 11;
} while (false);
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t81 = ($l8 >= $l14);
if ($t81) { break 20; }
$l15 = 7;
$l7 = $l18;
$l11 = $l8;
break 31;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = 0;
$t82 = ($l14 === $l11);
if ($t82) { break 2; }
$l8 = ($l13 + $l11) & 0xFFFFFFFF;
$l15 = ($l11 + 1) & 0xFFFFFFFF;
$l11 = $l15;
$t83 = $l8; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$t84 = ((((((ord($__astroPHP_M[$t83])) & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t84) { continue 1; }
break;
}
$l11 = ($l15 + 4294967294) & 0xFFFFFFFF;
break 29;
} while (false);
$l15 = $l17;
$l11 = $l16;
break 30;
} while (false);
$l8 = ($l11 + 1) & 0xFFFFFFFF;
$t85 = ($l8 >= $l14);
if ($t85) { break 17; }
$l15 = 8;
$l7 = $l18;
$l11 = $l8;
break 29;
} while (false);
f549(($l6 + 608) & 0xFFFFFFFF);
$l7 = 0;
break 30;
} while (false);
do {
$t86 = $l6 + 20; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l8 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = f1474($l11, $l8, 10);
$t88 = $t87;
if ($t88) { break 1; }
$t89 = f2825($l11, $l8, 1064987, 2);
$l14 = ($t89) ? $l10 : $l15;
break 30;
} while (false);
$l14 = ($l10 + 4294967295) & 0xFFFFFFFF;
break 29;
} while (false);
f2967($l18, $l14, 1080252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1080268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1080284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1080300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t90 = (($l13 + $l19) & 0xFFFFFFFF); if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$l20 = ord($__astroPHP_M[$t90]);
$t91 = ($l20 === 42);
if ($t91) { break 6; }
$t92 = ($l20 !== 47);
if ($t92) { break 1; }
$l15 = 5;
break 7;
} while (false);
$t93 = (($l18 & 1) === 0);
if ($t93) { break 1; }
$l17 = 4;
break 4;
} while (false);
$t94 = f1326(($l6 + 32) & 0xFFFFFFFF);
$t95 = $t94;
if ($t95) { break 13; }
do {
$t96 = ($l8 + 4294967264) & 0xFFFFFFFF;
if ($t96 === 0) { break 17; } elseif ($t96 === 1) { break 21; } elseif ($t96 === 2) { break 21; } elseif ($t96 === 3) { break 21; } elseif ($t96 === 4) { break 14; } else { break 1; }
} while (false);
$t97 = ($l8 === 9);
if ($t97) { break 16; }
$t98 = ($l8 !== 95);
if ($t98) { break 20; }
break 13;
} while (false);
$t99 = (($l13 + $l19) & 0xFFFFFFFF); if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$l15 = ord($__astroPHP_M[$t99]);
$t100 = ($l15 === 42);
if ($t100) { break 5; }
$t101 = ($l15 !== 47);
if ($t101) { break 1; }
$l15 = 5;
break 6;
} while (false);
$t102 = (($l18 & 1) === 0);
if ($t102) { break 9; }
$l17 = 0;
} while (false);
$l15 = 7;
$l7 = 1;
break 17;
} while (false);
$l15 = 6;
} while (false);
$l7 = $l18;
$l11 = $l19;
$l17 = 4;
break 15;
} while (false);
$l15 = 6;
} while (false);
$l7 = $l18;
$l11 = $l19;
$l17 = 0;
break 13;
} while (false);
$l15 = 8;
break 8;
} while (false);
$l15 = 7;
break 7;
} while (false);
$l15 = 1;
break 6;
} while (false);
$l15 = 0;
$t103 = f1326(($l6 + 32) & 0xFFFFFFFF);
$t104 = $t103;
if ($t104) { break 2; }
$l15 = 0;
do {
$t105 = ($l8 + 4294967264) & 0xFFFFFFFF;
if ($t105 === 0) { break 6; } elseif ($t105 === 1) { break 10; } elseif ($t105 === 2) { break 10; } elseif ($t105 === 3) { break 10; } elseif ($t105 === 4) { break 2; } else { break 1; }
} while (false);
$t106 = ($l8 === 9);
if ($t106) { break 5; }
$t107 = ($l8 !== 95);
if ($t107) { break 9; }
} while (false);
$l15 = 0;
} while (false);
$l7 = 0;
break 7;
} while (false);
$l15 = 3;
break 2;
} while (false);
$l15 = 2;
} while (false);
$l7 = $l18;
break 4;
} while (false);
$l7 = 0;
} while (false);
$l15 = $l17;
break 2;
} while (false);
$l15 = 1;
$l7 = 1;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1319(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
do {
$t108 = ($l7 === 0);
if ($t108) { break 1; }
$t109 = $l6 + 80; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l6 + 88; $t111 = ((unpack('V', $__astroPHP_M, $t109)[1]) + $l14) & 0xFFFFFFFF; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
} while (false);
f747(($l6 + 1488) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$t112 = $l6 + 616; $t113 = 0; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l6 + 608; $t115 = 4; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l6 + 1496; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$l21 = unpack('P', $__astroPHP_M, $t116)[1];
$t117 = $l6 + 328; $t118 = $l21; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l6 + 1488; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l6 + 320; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l6 + 576; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l6 + 620; $t124 = unpack('V', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$l17 = ($l6 + 344) & 0xFFFFFFFF;
$l11 = ($l21 & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t125 = $l6 + 344; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l10 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = (($l11 & 255) === 0);
if ($t126) { break 2; }
$t127 = $l10;
if ($t127) { break 2; }
f744(($l6 + 8) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
do {
$t128 = $l6 + 8; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$l10 = ord($__astroPHP_M[$t128]);
$t129 = ($l10 === 255);
if ($t129) { break 1; }
$t130 = $l6 + 12; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
f286(($l6 + 608) & 0xFFFFFFFF, $l10, unpack('V', $__astroPHP_M, $t130)[1]);
$t131 = $l6 + 328; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$l11 = ord($__astroPHP_M[$t131]);
continue 2;
} while (false);
break;
}
$t132 = $l6 + 344; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l10 = unpack('V', $__astroPHP_M, $t132)[1];
} while (false);
$l13 = 0;
$t133 = $l6 + 344; $t134 = 0; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
do {
$t135 = ($l10 === 0);
if ($t135) { break 1; }
$l11 = ($l6 + 352) & 0xFFFFFFFF;
$t136 = $l6 + 348; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
f774($l11, unpack('V', $__astroPHP_M, $t136)[1]);
f306($l11, $l10);
$l13 = 1;
} while (false);
f1315(($l6 + 32) & 0xFFFFFFFF);
$t137 = $l6 + 360; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = $l6 + 192; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
f809(($l6 + 1456) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t137)[1]) + (unpack('V', $__astroPHP_M, $t138)[1])) & 0xFFFFFFFF);
$t139 = $l6 + 192; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l6 + 1496; $t141 = unpack('V', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l6 + 184; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l6 + 1488; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
f689(($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1488) & 0xFFFFFFFF);
$t145 = $l6 + 360; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l6 + 1480; $t147 = unpack('V', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l6 + 352; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l6 + 1472; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
f689(($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF);
$t151 = $l6 + 208; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
$t152 = $l6 + 1491; $t153 = unpack('P', $__astroPHP_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l6 + 216; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = $l6 + 1499; $t156 = unpack('V', $__astroPHP_M, $t154)[1]; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l6 + 1456; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
$l21 = unpack('P', $__astroPHP_M, $t157)[1];
$t158 = $l6 + 1464; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l8 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l6 + 608; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l11 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = $l6 + 612; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l14 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = $l6 + 616; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$l22 = unpack('P', $__astroPHP_M, $t161)[1];
f545(($l6 + 196) & 0xFFFFFFFF);
f2666(($l6 + 220) & 0xFFFFFFFF);
f553(($l6 + 32) & 0xFFFFFFFF);
f553(($l6 + 48) & 0xFFFFFFFF);
f544(($l6 + 112) & 0xFFFFFFFF);
f545(($l6 + 364) & 0xFFFFFFFF);
f542($l17);
f551(($l6 + 256) & 0xFFFFFFFF);
f548(($l6 + 376) & 0xFFFFFFFF);
$t162 = $l6 + 1499; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = $l6 + 1464; $t164 = unpack('V', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l6 + 1491; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
$t166 = $l6 + 1456; $t167 = unpack('P', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
do {
do {
do {
$t168 = ($l7 === 0);
if ($t168) { break 1; }
f757($l6, $l2, $l3, $l12, $l18, 1080232);
$t169 = $l6; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$t170 = $l6 + 600; $t171 = unpack('P', $__astroPHP_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
__st64($__astroPHP_M, $t170, $t171);
f2803(($l6 + 1472) & 0xFFFFFFFF, 1080248, 1, $l12);
$t172 = $l6 + 620; $t173 = 14; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l6 + 612; $t175 = 26; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l6 + 616; $t177 = ($l6 + 600) & 0xFFFFFFFF; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l6 + 608; $t179 = ($l6 + 1472) & 0xFFFFFFFF; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
f743(($l6 + 1488) & 0xFFFFFFFF, 1048576, ($l6 + 608) & 0xFFFFFFFF);
$t180 = $l6 + 1492; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l18 = unpack('V', $__astroPHP_M, $t180)[1];
do {
do {
$t181 = $l6 + 1496; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l10 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l1 + 8; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l12 = unpack('V', $__astroPHP_M, $t182)[1];
$t183 = $l12 + 16; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l7 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = ($l10 > $l7);
if ($t184) { break 1; }
$l7 = ($l7 - $l10) & 0xFFFFFFFF;
$t185 = $l12; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = ($l7 < (unpack('V', $__astroPHP_M, $t185)[1]));
if ($t186) { break 1; }
$t187 = $l12 + 16; $t188 = $l7; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
break 2;
} while (false);
$t189 = f2853($l1, 1, $l10);
$l7 = $t189;
$t190 = ($l7 === 0);
if ($t190) { break 4; }
} while (false);
do {
$t191 = ($l10 === 0);
if ($t191) { break 1; }
__copy($__astroPHP_M, $l7, $l18, $l10);
} while (false);
f26(($l6 + 1488) & 0xFFFFFFFF);
f1319(($l6 + 608) & 0xFFFFFFFF, $l1, $l7, $l10, ($l4 & 16711680) ? 4278255873 : 4278190337, ($l5 & 4294902015) | 256);
f1320(($l6 + 1176) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF);
$t192 = f754($l1, 0, $l15, $l9);
$l12 = $t192;
$t193 = $l6 + 1184; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$l15 = unpack('V', $__astroPHP_M, $t193)[1];
$t194 = $l6 + 1176; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$l23 = unpack('P', $__astroPHP_M, $t194)[1];
f550(($l6 + 1424) & 0xFFFFFFFF);
f26(($l6 + 1472) & 0xFFFFFFFF);
break 2;
} while (false);
$t195 = $l6 + 700; $t196 = 4278255873; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l6 + 692; $t198 = 4294967295; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
__st64($__astroPHP_M, $t197, $t198);
$t199 = $l6 + 688; $t200 = $l1; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$l15 = 0;
$t201 = $l6 + 684; $t202 = 0; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l6 + 676; $t204 = 4; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
__st64($__astroPHP_M, $t203, $t204);
$t205 = $l6 + 672; $t206 = $l1; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l6 + 668; $t208 = 0; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$t209 = $l6 + 660; $t210 = 4; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
__st64($__astroPHP_M, $t209, $t210);
$t211 = $l6 + 648; $t212 = 0; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l6 + 636; $t214 = $l1; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255); $__astroPHP_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroPHP_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroPHP_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l6 + 632; $t216 = 0; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l6 + 624; $t218 = 4; if ($t217 < 0 || $t217 + 8 > $__astroPHP_N) __oob($t217);
__st64($__astroPHP_M, $t217, $t218);
$t219 = $l6 + 620; $t220 = $l3; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l6 + 616; $t222 = $l2; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l6 + 608; $t224 = 0; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
__st64($__astroPHP_M, $t223, $t224);
$t225 = f754($l1, 0, 0, ($l6 + 608) & 0xFFFFFFFF);
$l12 = $t225;
$l23 = 17179869184;
} while (false);
$l10 = 0;
$t226 = $l6 + 1480; $t227 = 0; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l6 + 1472; $t229 = 17179869184; if ($t228 < 0 || $t228 + 8 > $__astroPHP_N) __oob($t228);
__st64($__astroPHP_M, $t228, $t229);
$l7 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t230 = ($l7 === $l10);
if ($t230) { break 2; }
f1416($l1, $l2, $l3, $l4, $l5, ($l11 + $l10) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t231 = $l6 + 1480; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
f809(($l6 + 1488) & 0xFFFFFFFF, ((($l15 + $l8) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t231)[1])) & 0xFFFFFFFF);
$t232 = $l6 + 616; $t233 = $l15; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l6 + 608; $t235 = $l23; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
__st64($__astroPHP_M, $t234, $t235);
f689(($l6 + 1488) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF);
$t236 = $l6 + 616; $t237 = $l8; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l6 + 608; $t239 = $l21; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
__st64($__astroPHP_M, $t238, $t239);
f689(($l6 + 1488) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF);
$t240 = $l6 + 1480; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$t241 = $l6 + 616; $t242 = unpack('V', $__astroPHP_M, $t240)[1]; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l6 + 1472; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
$t244 = $l6 + 608; $t245 = unpack('P', $__astroPHP_M, $t243)[1]; if ($t244 < 0 || $t244 + 8 > $__astroPHP_N) __oob($t244);
__st64($__astroPHP_M, $t244, $t245);
f689(($l6 + 1488) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF);
$t246 = $l6 + 1496; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = $l0 + 8; $t248 = unpack('V', $__astroPHP_M, $t246)[1]; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l6 + 1488; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
$t250 = $l0; $t251 = unpack('P', $__astroPHP_M, $t249)[1]; if ($t250 < 0 || $t250 + 8 > $__astroPHP_N) __oob($t250);
__st64($__astroPHP_M, $t250, $t251);
$t252 = $l0 + 52; $t253 = $l13; if ($t252 < 0 || $t252 + 1 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255);
$t254 = $l0 + 44; $t255 = $l22; if ($t254 < 0 || $t254 + 8 > $__astroPHP_N) __oob($t254);
__st64($__astroPHP_M, $t254, $t255);
$t256 = $l0 + 40; $t257 = $l14; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255); $__astroPHP_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroPHP_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroPHP_M[$t256 + 3] = chr(($t257 >> 24) & 255);
$t258 = $l0 + 36; $t259 = $l11; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$t260 = $l0 + 32; $t261 = $l12; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255); $__astroPHP_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroPHP_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroPHP_M[$t260 + 3] = chr(($t261 >> 24) & 255);
$t262 = $l0 + 28; $t263 = $l3; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroPHP_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroPHP_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$t264 = $l0 + 24; $t265 = 0; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$__astroPHP_M[$t264] = chr($t265 & 255); $__astroPHP_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroPHP_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroPHP_M[$t264 + 3] = chr(($t265 >> 24) & 255);
$t266 = $l6 + 1456; if ($t266 < 0 || $t266 + 8 > $__astroPHP_N) __oob($t266);
$t267 = $l0 + 12; $t268 = unpack('P', $__astroPHP_M, $t266)[1]; if ($t267 < 0 || $t267 + 8 > $__astroPHP_N) __oob($t267);
__st64($__astroPHP_M, $t267, $t268);
$t269 = $l6 + 1464; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$t270 = $l0 + 20; $t271 = unpack('V', $__astroPHP_M, $t269)[1]; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255); $__astroPHP_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroPHP_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroPHP_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 1504) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1416($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroPHP_G0 - 896) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 6; } else { break 6; }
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
do {
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l8 = ord($__astroPHP_M[$t3]);
$t4 = ($l8 + 4294967285) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 16; } elseif ($t4 === 2) { break 16; } elseif ($t4 === 3) { break 16; } elseif ($t4 === 4) { break 6; } elseif ($t4 === 5) { break 16; } elseif ($t4 === 6) { break 16; } elseif ($t4 === 7) { break 3; } elseif ($t4 === 8) { break 7; } elseif ($t4 === 9) { break 16; } elseif ($t4 === 10) { break 4; } elseif ($t4 === 11) { break 16; } elseif ($t4 === 12) { break 16; } elseif ($t4 === 13) { break 5; } else { break 1; }
} while (false);
$t5 = ($l8 + 4294967264) & 0xFFFFFFFF;
if ($t5 === 0) { break 9; } elseif ($t5 === 1) { break 10; } else { break 15; }
} while (false);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (unpack('V', $__astroPHP_M, $t6)[1]) + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f1417($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroPHP_M, $t7)[1], $l6);
break 14;
} while (false);
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 24) & 0xFFFFFFFF, $l6);
break 13;
} while (false);
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
break 12;
} while (false);
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) + 4294967264) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 4; } else { break 11; }
} while (false);
$t13 = $l5 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l8 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = ((unpack('V', $__astroPHP_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l8 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l8 = unpack('V', $__astroPHP_M, $t15)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t16 = ($l5 === 0);
if ($t16) { break 11; }
f1419($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l5 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 52; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l5 === 0);
if ($t19) { break 9; }
f1417($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 9;
} while (false);
$t20 = $l5 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l8 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = ((unpack('V', $__astroPHP_M, $t21)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t22 = $l8 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l8 = unpack('V', $__astroPHP_M, $t22)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t23 = ($l5 === 0);
if ($t23) { break 9; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l8 + 24; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = ((unpack('V', $__astroPHP_M, $t25)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t26 = $l8 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = unpack('V', $__astroPHP_M, $t26)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = ($l5 === 0);
if ($t27) { break 8; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l5 + 12; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l8 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l8 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l5 = ((unpack('V', $__astroPHP_M, $t29)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t30 = $l8 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t31 = ($l5 === 0);
if ($t31) { break 7; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l8 + 24; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ((unpack('V', $__astroPHP_M, $t33)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t34 = $l8 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t35 = ($l5 === 0);
if ($t35) { break 6; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = $l5 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l8 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l5 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l8 < $l9);
if ($t39) { break 3; }
break 4;
} while (false);
$t40 = $l5 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l8 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = ((unpack('V', $__astroPHP_M, $t41)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t42 = $l8 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l8 = unpack('V', $__astroPHP_M, $t42)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t43 = ($l5 === 0);
if ($t43) { break 4; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l5 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l8 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l8 + 24; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l5 = ((unpack('V', $__astroPHP_M, $t45)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t46 = $l8 + 20; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l8 = unpack('V', $__astroPHP_M, $t46)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t47 = ($l5 === 0);
if ($t47) { break 3; }
f1416($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f757(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l8, $l9, 1080332);
$t48 = $l7 + 8; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l7 + 16; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
f2803(($l7 + 24) & 0xFFFFFFFF, 1080248, 1, $l8);
$t51 = $l7 + 60; $t52 = 14; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 52; $t54 = 26; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l7 + 56; $t56 = ($l7 + 16) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l7 + 48; $t58 = ($l7 + 24) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
f743(($l7 + 36) & 0xFFFFFFFF, 1048576, ($l7 + 48) & 0xFFFFFFFF);
$t59 = $l7 + 40; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l9 = unpack('V', $__astroPHP_M, $t59)[1];
do {
do {
do {
$t60 = $l7 + 44; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l8 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l0 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l8 > $l2);
if ($t63) { break 1; }
$l2 = ($l2 - $l8) & 0xFFFFFFFF;
$t64 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l2 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l1 + 16; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = f2853($l0, 1, $l8);
$l2 = $t68;
$t69 = ($l2 === 0);
if ($t69) { break 2; }
} while (false);
$l1 = ($l7 + 772) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
do {
$t70 = ($l8 === 0);
if ($t70) { break 1; }
__copy($__astroPHP_M, $l2, $l9, $l8);
} while (false);
f26(($l7 + 36) & 0xFFFFFFFF);
f1319(($l7 + 48) & 0xFFFFFFFF, $l0, $l2, $l8, ($l3 & 16711680) ? 4278255873 : 4278190337, $l4);
f1320(($l7 + 620) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF);
__copy($__astroPHP_M, $l5, $l1, 96);
f689($l6, ($l7 + 620) & 0xFFFFFFFF);
f550(($l7 + 868) & 0xFFFFFFFF);
f26(($l7 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l7 + 896) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1417($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
f2604(($l7 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l8 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l8 === 0);
if ($t2) { break 1; }
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l9 = ord($__astroPHP_M[$t3]);
$t4 = ((($l9 << (7 & 31)) & 0xFFFFFFFF) | ($l9 >> (1 & 31))) & 191;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 7; } elseif ($t4 === 2) { break 7; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 7; } elseif ($t4 === 5) { break 5; } elseif ($t4 === 6) { break 4; } else { break 7; }
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t5 = (($l5 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f1421($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF, $l6);
break 5;
} while (false);
$t6 = (($l5 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f1418($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
$t7 = (($l5 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l9 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) !== 255);
if ($t9) { break 2; }
break 3;
} while (false);
$l9 = ($l5 + 4) & 0xFFFFFFFF;
$t10 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f1420($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t10)[1]) + 16) & 0xFFFFFFFF, $l6);
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l9 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l9 + 24; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 255);
if ($t13) { break 2; }
f1420($l0, $l1, $l2, $l3, $l4, ($l9 + 24) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
f1418($l0, $l1, $l2, $l3, $l4, ($l9 + 8) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1418($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
$t1 = ($l7 + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 7; } elseif ($t1 === 1) { break 12; } elseif ($t1 === 2) { break 12; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 12; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 12; } elseif ($t1 === 8) { break 12; } elseif ($t1 === 9) { break 5; } elseif ($t1 === 10) { break 8; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 12; } elseif ($t1 === 13) { break 12; } elseif ($t1 === 14) { break 12; } elseif ($t1 === 15) { break 12; } elseif ($t1 === 16) { break 12; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 10; } else { break 2; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]) + 52; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 11; }
break 10;
} while (false);
$t5 = ($l7 !== 11);
if ($t5) { break 10; }
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (unpack('V', $__astroPHP_M, $t6)[1]) + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
break 9;
} while (false);
$t8 = $l5 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 3;
} while (false);
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
f1418($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = ((unpack('V', $__astroPHP_M, $t10)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l7 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = ((unpack('V', $__astroPHP_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l7 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t14 = ($l5 === 0);
if ($t14) { break 6; }
f1419($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l5 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l7 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = ((unpack('V', $__astroPHP_M, $t16)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t17 = $l7 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t18 = ($l5 === 0);
if ($t18) { break 5; }
f1418($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l5 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l7 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = ((unpack('V', $__astroPHP_M, $t20)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t21 = $l7 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t22 = ($l5 === 0);
if ($t22) { break 4; }
f1416($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = $l5 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l7 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = ((unpack('V', $__astroPHP_M, $t24)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t25 = $l7 + 20; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l7 = unpack('V', $__astroPHP_M, $t25)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t26 = ($l5 === 0);
if ($t26) { break 3; }
f1416($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1417($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1419($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
$t1 = ($l7 === 11);
if ($t1) { break 1; }
$t2 = ($l7 === 19);
if ($t2) { break 2; }
do {
$t3 = ($l7 === 64);
if ($t3) { break 1; }
f1418($l0, $l1, $l2, $l3, $l4, $l5, $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f1418($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (unpack('V', $__astroPHP_M, $t5)[1]) + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f1417($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroPHP_M, $t6)[1], $l6);
return;
} while (false);
do {
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 1; }
f1417($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1420($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t1 = ((($l7 << (7 & 31)) & 0xFFFFFFFF) | (($l7 & 254) >> (1 & 31))) & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 5; } else { break 6; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f1421($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f1418($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
f1420($l0, $l1, $l2, $l3, $l4, ($l7 + 16) & 0xFFFFFFFF, $l6);
$l5 = ($l7 + 24) & 0xFFFFFFFF;
$t5 = $l7 + 24; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
$t6 = ($l7 !== 255);
if ($t6) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l7 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 255);
if ($t9) { break 1; }
f1418($l0, $l1, $l2, $l3, $l4, ($l7 + 8) & 0xFFFFFFFF, $l6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1421($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
f2604(($l7 + 8) & 0xFFFFFFFF, $l5);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
f1420($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1422($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = $l3 & 15;
$t2 = f3027($l2, 16.0, (float)((($l3 < 65)) ? $l4 : (($l4 + 9) & 0xFFFFFFFF)));
$l2 = $t2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1423($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0.0;
$l2 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = f3027($l2, 8.0, (float)((ord($__astroPHP_M[$t1])) & 7));
$l2 = $t2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1424($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0.0;
$l2 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = f3027($l2, 2.0, (float)((ord($__astroPHP_M[$t1])) & 1));
$l2 = $t2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1425($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f3012(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 9; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 31; $t4 = ord($__astroPHP_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f2990(1065408, 43, ($l2 + 31) & 0xFFFFFFFF, 1065500, 1081728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l3 = unpack('e', $__astroPHP_M, $t5)[1];
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1426($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l0 === $l2);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = ord($__astroPHP_M[$t1]);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l0 = $l3;
$t2 = ($l1 === 95);
if ($t2) { continue 1; }
$l0 = $l1 & 15;
$t3 = f3027($l4, 16.0, (float)((($l1 < 65)) ? $l0 : (($l0 + 9) & 0xFFFFFFFF)));
$l4 = $t3;
$l0 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1427($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l0 === $l2);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = ord($__astroPHP_M[$t1]);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l0 = $l3;
$t2 = ($l1 === 95);
if ($t2) { continue 1; }
$t3 = f3027($l4, 8.0, (float)($l1 & 7));
$l4 = $t3;
$l0 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

