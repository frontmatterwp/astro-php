<?php
namespace AstroPHP\Internal\Generated;
final class C380 {
public static function f380($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l7 = $l6;
$t3 = ($l5 >= $l7);
if ($t3) { break 1; }
do {
$t4 = ($l7 === $l4);
if ($t4) { break 1; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t5 = (($l7 + $l6) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l8 = ord($__astroPHP_M[$t5]);
$t6 = $l8 + 1097600; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7) { break 2; }
$l8 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l8;
$t8 = ((($l7 + $l8) & 0xFFFFFFFF) === $l4);
if ($t8) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
$l6 = $l6;
break 3;
} while (false);
$t9 = $l0 + 56; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 64; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = C300::f300(unpack('V', $__astroPHP_M, $t11)[1], ($l4 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF);
$l6 = $t13;
do {
$t14 = $l0 + 160; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 152; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l7 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 + 156; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 160; $t21 = ($l7 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l7 = 1;
break 6;
} while (false);
$l10 = ($l7 + 32) & 0xFFFFFFFF;
$l6 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l6;
$l6 = ($l7 + $l8) & 0xFFFFFFFF;
$t22 = $l6; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l9 = ord($__astroPHP_M[$t22]);
$t23 = $l9 + 1097600; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24) { break 2; }
$t25 = (($l6 + 1) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l9 = ord($__astroPHP_M[$t25]);
$t26 = $l9 + 1097600; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ord($__astroPHP_M[$t26]);
if ($t27) { break 5; }
$t28 = (($l6 + 2) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l9 = ord($__astroPHP_M[$t28]);
$t29 = $l9 + 1097600; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ord($__astroPHP_M[$t29]);
if ($t30) { break 4; }
$t31 = (($l6 + 3) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l6 = ord($__astroPHP_M[$t31]);
$t32 = $l6 + 1097600; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ord($__astroPHP_M[$t32]);
if ($t33) { break 3; }
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l6 = $l8;
$t34 = ($l8 !== 32);
if ($t34) { continue 1; }
break;
}
$l6 = $l10;
continue 6;
} while (false);
$l9 = $l9;
$l6 = $l8;
break 4;
} while (false);
$l9 = $l6;
$l6 = ($l8 + 3) & 0xFFFFFFFF;
break 3;
} while (false);
$l9 = $l9;
$l6 = ($l8 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = $l9;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$l8 = ($l7 + $l6) & 0xFFFFFFFF;
do {
$l7 = $l9;
$t35 = ($l7 === 36);
if ($t35) { break 1; }
do {
$t36 = ($l7 === 13);
if ($t36) { break 1; }
do {
$t37 = ($l7 !== 96);
if ($t37) { break 1; }
$l7 = 1;
$l6 = $l2;
break 5;
} while (false);
C852::f852(($l3 + 16) & 0xFFFFFFFF, $l0, $l8);
$t38 = $l0 + 56; $t39 = ($l8 + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 15; $t41 = 1; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
C302::f302($l0, ($l3 + 16) & 0xFFFFFFFF, 1, ($l3 + 15) & 0xFFFFFFFF);
$t42 = $l0 + 56; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l3 + 24; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l3 + 40; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l3 + 32; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l3 + 15; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = C853::f853($l0, ($l3 + 32) & 0xFFFFFFFF, $l7, $l7, ord($__astroPHP_M[$t49]), $l1, $l2);
$l7 = $t50;
break 6;
} while (false);
C852::f852(($l3 + 16) & 0xFFFFFFFF, $l0, $l8);
$l7 = ($l8 + 1) & 0xFFFFFFFF;
$t51 = $l0 + 52; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l7 === (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 4; }
do {
do {
$t53 = $l7; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t53])) !== 10);
if ($t54) { break 1; }
$l6 = ($l8 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t55 = $l3 + 20; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l3 + 24; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t55)[1]) !== (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
C1788::f1788(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t58 = $l3 + 20; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = (unpack('V', $__astroPHP_M, $t58)[1]); $t60 = 10; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l3 + 20; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 20; $t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l6 = $l7;
} while (false);
$t64 = $l3 + 24; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l3 + 40; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l3 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l3 + 32; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = C853::f853($l0, ($l3 + 32) & 0xFFFFFFFF, $l6, $l7, 1, $l1, $l2);
$l7 = $t70;
break 5;
} while (false);
$l7 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = $l7;
$t71 = ($l7 === $l4);
if ($t71) { continue 1; }
$l6 = $l7;
$t72 = $l7; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$t73 = ((ord($__astroPHP_M[$t72])) !== 123);
if ($t73) { continue 1; }
break;
}
$l7 = 2;
$l6 = $l1;
} while (false);
$t74 = $l0 + 56; $t75 = ($l8 + $l7) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l7 = $l6;
break 2;
} while (false);
C306::f306($l0);
$l7 = 1;
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
