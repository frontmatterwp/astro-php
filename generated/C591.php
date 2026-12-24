<?php
namespace AstroPHP\Internal\Generated;
final class C591 {
public static function f591($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l11 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l4 = (ord($__astroPHP_M[$t14])) & 2;
$t15 = $l4;
if ($t15) { break 1; }
C1745::f1745(($l2 + 8) & 0xFFFFFFFF, $l3, 5);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = C896::f896(unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
$l5 = $t18;
do {
$t19 = $l1 + 328; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 320; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l6 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t22 = $l1 + 324; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('V', $__astroPHP_M, $t22)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 328; $t26 = ($l6 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
do {
do {
$t27 = $l1 + 296; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l11 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = (($l11 & 256) === 0);
if ($t28) { break 1; }
$l6 = 0;
$l5 = 255;
$l7 = 0;
break 2;
} while (false);
do {
$l8 = ($l11 & 0xFFFFFFFF);
$l9 = $l8 & 255;
$t29 = ($l9 !== 143);
if ($t29) { break 1; }
$t30 = $l1 + 288; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 548; $t32 = __shru64((unpack('P', $__astroPHP_M, $t30)[1]), 32); if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 16; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l11 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 296; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 288; $t38 = $l11; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
} while (false);
do {
do {
do {
$t39 = $l1 + 296; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l6 = ord($__astroPHP_M[$t39]);
$t40 = ($l6 + 4294967197) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 3; } elseif ($t40 === 3) { break 3; } elseif ($t40 === 4) { break 3; } elseif ($t40 === 5) { break 3; } elseif ($t40 === 6) { break 3; } elseif ($t40 === 7) { break 3; } elseif ($t40 === 8) { break 3; } elseif ($t40 === 9) { break 3; } elseif ($t40 === 10) { break 3; } elseif ($t40 === 11) { break 3; } elseif ($t40 === 12) { break 3; } elseif ($t40 === 13) { break 3; } elseif ($t40 === 14) { break 3; } elseif ($t40 === 15) { break 3; } elseif ($t40 === 16) { break 3; } elseif ($t40 === 17) { break 3; } elseif ($t40 === 18) { break 3; } elseif ($t40 === 19) { break 3; } elseif ($t40 === 20) { break 3; } elseif ($t40 === 21) { break 3; } elseif ($t40 === 22) { break 3; } elseif ($t40 === 23) { break 3; } elseif ($t40 === 24) { break 3; } elseif ($t40 === 25) { break 3; } elseif ($t40 === 26) { break 3; } elseif ($t40 === 27) { break 3; } elseif ($t40 === 28) { break 3; } elseif ($t40 === 29) { break 3; } elseif ($t40 === 30) { break 3; } elseif ($t40 === 31) { break 3; } elseif ($t40 === 32) { break 2; } elseif ($t40 === 33) { break 2; } elseif ($t40 === 34) { break 2; } elseif ($t40 === 35) { break 2; } else { break 1; }
} while (false);
$t41 = $l6;
if ($t41) { break 2; }
} while (false);
$l6 = 0;
$l5 = 255;
$l7 = 0;
$t42 = (($l8 & 255) !== 143);
if ($t42) { break 2; }
} while (false);
$t43 = $l1 + 553; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 553; $t45 = (ord($__astroPHP_M[$t43])) | 2; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
C177::f177($l2, $l1, 1);
$t46 = $l2 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l6 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l2; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l5 = ord($__astroPHP_M[$t47]);
$t48 = $l1 + 553; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 553; $t50 = ((ord($__astroPHP_M[$t48])) & 253) | $l4; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$l6 = $l6;
$l5 = $l5;
$l7 = (int)(($l9 === 143));
} while (false);
$l7 = $l7;
$l5 = $l5;
$l4 = $l6;
$t51 = $l1 + 548; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l8 = unpack('V', $__astroPHP_M, $t51)[1];
do {
do {
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l10 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l10 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l6 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l6 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l9 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l9 >= 24);
if ($t55) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t56 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l9 < (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
$t58 = $l6 + 16; $t59 = $l9; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l1 = $l9;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t60 = $l6;
if ($t60) { break 1; }
$t61 = C1786::f1786($l10, 4, 24);
$l1 = $t61;
} while (false);
do {
$l1 = $l1;
$t62 = $l1;
if ($t62) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = $l1 + 20; $t64 = $l7; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l1 + 16; $t66 = 4294967295; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 12; $t68 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 8; $t70 = $l5; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 4; $t72 = $l8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1; $t74 = $l3; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 4; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = 30; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
