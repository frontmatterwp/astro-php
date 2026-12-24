<?php
namespace AstroPHP\Internal\Generated;
final class C523 {
public static function f523($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$l6 = ($l5 + 4294967183) & 0xFFFFFFFF;
$t2 = $l6;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 1; } elseif ($t2 === 6) { break 1; } elseif ($t2 === 7) { break 1; } elseif ($t2 === 8) { break 1; } elseif ($t2 === 9) { break 1; } elseif ($t2 === 10) { break 1; } elseif ($t2 === 11) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l5 !== 107);
if ($t3) { break 1; }
$t4 = $l1 + 542; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) << (16 & 31)) & 0xFFFFFFFF;
if ($t5) { break 3; }
} while (false);
C494::f494(($l3 + 24) & 0xFFFFFFFF, $l1);
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$l4 = $l6;
$t7 = $l3 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$l2 = $l7;
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l12 = unpack('P', $__astroPHP_M, $t8)[1];
$l5 = ($l12 & 0xFFFFFFFF);
$t9 = (($l5 & 255) + 4294967183) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 7; } elseif ($t9 === 2) { break 7; } elseif ($t9 === 3) { break 7; } elseif ($t9 === 4) { break 7; } elseif ($t9 === 5) { break 7; } elseif ($t9 === 6) { break 7; } elseif ($t9 === 7) { break 7; } elseif ($t9 === 8) { break 7; } elseif ($t9 === 9) { break 7; } elseif ($t9 === 10) { break 7; } elseif ($t9 === 11) { break 3; } else { break 7; }
} while (false);
$t10 = $l3 + 63; $t11 = $l4; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
$l5 = 1;
do {
do {
do {
$t12 = $l6;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 1; } elseif ($t12 === 3) { break 1; } elseif ($t12 === 4) { break 1; } elseif ($t12 === 5) { break 1; } elseif ($t12 === 6) { break 1; } elseif ($t12 === 7) { break 1; } elseif ($t12 === 8) { break 1; } elseif ($t12 === 9) { break 1; } elseif ($t12 === 10) { break 1; } elseif ($t12 === 11) { break 2; } else { break 1; }
} while (false);
$t13 = $l3 + 68; $t14 = 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 64; $t16 = ($l3 + 63) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C1871::f1871(1049569, ($l3 + 64) & 0xFFFFFFFF, 1094416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
$l6 = $l5;
do {
$t17 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t17) { break 1; }
$t18 = $l1 + 298; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t20 = $l1 + 292; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 548; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C151::f151(($l3 + 64) & 0xFFFFFFFF, $l1);
$t23 = $l3 + 64; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l11 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l3 + 72; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l12 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 296; $t26 = $l12; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 288; $t28 = $l11; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l4 = (($l12 & 0xFFFFFFFF)) & 255;
$l5 = ($l4 + 4294967291) & 0xFFFFFFFF;
$t29 = ($l5 > 31);
if ($t29) { break 3; }
$t30 = ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 2684355073) === 0);
if ($t30) { break 3; }
break 4;
} while (false);
C535::f535(($l3 + 8) & 0xFFFFFFFF, $l1);
$t31 = $l3 + 8; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l4 = ord($__astroPHP_M[$t31]);
$t32 = $l3 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
break 5;
} while (false);
do {
$t33 = (($l12 & 256) === 0);
if ($t33) { break 1; }
$l4 = $l6;
$l2 = $l7;
break 5;
} while (false);
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l12 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 63; $t36 = $l5; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$l4 = 1;
do {
do {
do {
$t37 = (($l5 & 255) + 4294967183) & 0xFFFFFFFF;
if ($t37 === 0) { break 3; } elseif ($t37 === 1) { break 1; } elseif ($t37 === 2) { break 1; } elseif ($t37 === 3) { break 1; } elseif ($t37 === 4) { break 1; } elseif ($t37 === 5) { break 1; } elseif ($t37 === 6) { break 1; } elseif ($t37 === 7) { break 1; } elseif ($t37 === 8) { break 1; } elseif ($t37 === 9) { break 1; } elseif ($t37 === 10) { break 1; } elseif ($t37 === 11) { break 2; } else { break 1; }
} while (false);
$t38 = $l3 + 68; $t39 = 24; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 64; $t41 = ($l3 + 63) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C1871::f1871(1049569, ($l3 + 64) & 0xFFFFFFFF, 1094416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
$l8 = $l4;
$l4 = $l7;
$l2 = $l6;
do {
$t42 = (((($l5 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t42) { break 1; }
$t43 = $l1 + 298; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = (((ord($__astroPHP_M[$t43])) & 1) === 0);
if ($t44) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t45 = $l1 + 292; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 548; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C151::f151(($l3 + 64) & 0xFFFFFFFF, $l1);
$t48 = $l3 + 64; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l12 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l3 + 72; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l1 + 296; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 288; $t53 = $l12; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
C536::f536(($l3 + 16) & 0xFFFFFFFF, $l2, $l4, $l1);
$t54 = $l1 + 548; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l3 + 20; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 16; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l6 = ord($__astroPHP_M[$t56]);
do {
do {
$t57 = $l1 + 544; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l9 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l9 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l4 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l7 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l7 >= 24);
if ($t60) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t61 = $l4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l7 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l4 + 16; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l1 = $l7;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t65 = $l4;
if ($t65) { break 1; }
$t66 = C1786::f1786($l9, 4, 24);
$l1 = $t66;
} while (false);
$l1 = $l1;
$t67 = ($l1 === 0);
if ($t67) { break 5; }
$t68 = $l1 + 21; $t69 = 0; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l1 + 20; $t71 = $l8; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l1 + 16; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 12; $t75 = $l5; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 8; $t77 = $l6; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l1 + 4; $t79 = $l2; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1; $t81 = ($l11 & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l4 = 29;
$l2 = $l1;
break 4;
} while (false);
do {
do {
do {
$t82 = ($l4 + 4294967200) & 0xFFFFFFFF;
if ($t82 === 0) { break 4; } elseif ($t82 === 1) { break 3; } elseif ($t82 === 2) { break 3; } elseif ($t82 === 3) { break 3; } elseif ($t82 === 4) { break 3; } elseif ($t82 === 5) { break 3; } elseif ($t82 === 6) { break 3; } elseif ($t82 === 7) { break 3; } elseif ($t82 === 8) { break 3; } elseif ($t82 === 9) { break 3; } elseif ($t82 === 10) { break 3; } elseif ($t82 === 11) { break 1; } elseif ($t82 === 12) { break 3; } elseif ($t82 === 13) { break 3; } elseif ($t82 === 14) { break 3; } elseif ($t82 === 15) { break 3; } elseif ($t82 === 16) { break 4; } elseif ($t82 === 17) { break 3; } elseif ($t82 === 18) { break 3; } elseif ($t82 === 19) { break 3; } elseif ($t82 === 20) { break 3; } elseif ($t82 === 21) { break 3; } elseif ($t82 === 22) { break 3; } elseif ($t82 === 23) { break 3; } elseif ($t82 === 24) { break 3; } elseif ($t82 === 25) { break 3; } elseif ($t82 === 26) { break 3; } elseif ($t82 === 27) { break 4; } else { break 2; }
} while (false);
$t83 = $l1 + 542; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$t84 = ord($__astroPHP_M[$t83]);
if ($t84) { break 2; }
break 3;
} while (false);
$t85 = ($l4 === 147);
if ($t85) { break 2; }
} while (false);
C523::f523(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t86 = $l3 + 40; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$l4 = ord($__astroPHP_M[$t86]);
$t87 = $l3 + 44; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l5 = unpack('V', $__astroPHP_M, $t87)[1];
break 2;
} while (false);
C526::f526(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
$t88 = $l3 + 48; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$l4 = ord($__astroPHP_M[$t88]);
$t89 = $l3 + 52; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l5 = unpack('V', $__astroPHP_M, $t89)[1];
} while (false);
C536::f536(($l3 + 32) & 0xFFFFFFFF, $l4, $l5, $l1);
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l5 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l3 + 36; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l7 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l3 + 32; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$l8 = ord($__astroPHP_M[$t92]);
do {
do {
$t93 = $l1 + 544; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l10 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l10 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l4 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l4 + 16; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l9 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l9 >= 24);
if ($t96) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t97 = $l4; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l9 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l4 + 16; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l1 = $l9;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t101 = $l4;
if ($t101) { break 1; }
$t102 = C1786::f1786($l10, 4, 24);
$l1 = $t102;
} while (false);
$l1 = $l1;
$t103 = ($l1 === 0);
if ($t103) { break 2; }
$t104 = $l1 + 21; $t105 = 1; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l1 + 20; $t107 = $l6; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255);
$t108 = $l1 + 16; $t109 = 4294967295; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1 + 12; $t111 = $l7; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 8; $t113 = $l8; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$t114 = $l1 + 4; $t115 = $l5; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l1; $t117 = $l2; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$l4 = 29;
$l2 = $l1;
} while (false);
$t118 = $l0; $t119 = $l4; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l0 + 4; $t121 = $l2; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
