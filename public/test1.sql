-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2019 at 12:15 PM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test1`
--

-- --------------------------------------------------------

--
-- Table structure for table `a1_categories`
--

CREATE TABLE `a1_categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `question_number` int(11) NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `a1_categories`
--

INSERT INTO `a1_categories` (`category_id`, `name`, `question_number`, `inserted_timestamp`) VALUES
(1, 'مسلکی', 60, '2019-01-13 06:14:15'),
(2, 'مدیریتی', 40, '2019-01-12 00:31:56'),
(3, 'تست', 15, '2019-01-15 09:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `a1_departments`
--

CREATE TABLE `a1_departments` (
  `department_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `a1_departments`
--

INSERT INTO `a1_departments` (`department_id`, `name`, `inserted_timestamp`) VALUES
(1, 'معاونیت انسجام وانکشاف سیستم های معلومات', '2019-01-06 06:17:33'),
(2, 'معاونیت احصائیه و معلومات', '2019-01-06 07:05:01'),
(5, 'معاونیت امور اداری', '2019-01-06 08:48:44'),
(7, 'تست', '2019-01-13 11:12:55');

-- --------------------------------------------------------

--
-- Table structure for table `a1_deputies`
--

CREATE TABLE `a1_deputies` (
  `deputy_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department_id` int(11) NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `a1_deputies`
--

INSERT INTO `a1_deputies` (`deputy_id`, `name`, `department_id`, `inserted_timestamp`) VALUES
(1, 'ریاست انکشاف سیستم های معلوماتی', 1, '2019-01-06 06:17:00'),
(6, 'ریاست احصائیه های نفوس', 2, '2019-01-06 08:48:03'),
(8, 'ریاست ای تی', 1, '2019-01-07 11:23:29'),
(9, 'ریاست منابع بشری', 5, '2019-01-09 05:39:45'),
(10, 'ریاست امور جنسی', 0, '2019-01-09 06:20:49');

-- --------------------------------------------------------

--
-- Table structure for table `a1_exam`
--

CREATE TABLE `a1_exam` (
  `exam_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `exam_date` date NOT NULL,
  `representative` varchar(255) DEFAULT NULL,
  `examiner` varchar(255) DEFAULT NULL,
  `categories` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `a1_exam`
--

INSERT INTO `a1_exam` (`exam_id`, `name`, `exam_date`, `representative`, `examiner`, `categories`) VALUES
(7, 'category', '2019-01-17', 'test', 'test', 'مسلکی,مدیریتی,تست'),
(8, 'امتحانات بست های چهارم و پنجم', '2019-01-19', 'aqaye ahmadi', 'تست1', 'مسلکی,مدیریتی'),
(9, '120بست', '2019-01-21', 'اقای استانکزی', 'اقای احمدی', 'مسلکی,مدیریتی');

-- --------------------------------------------------------

--
-- Table structure for table `a1_question_bank`
--

CREATE TABLE `a1_question_bank` (
  `question_id` bigint(20) NOT NULL,
  `subject_id` bigint(20) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `question` varchar(4000) CHARACTER SET utf8 NOT NULL,
  `opt1` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `opt2` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `opt3` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `opt4` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `correct_answer` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `isActive` int(1) NOT NULL DEFAULT '1',
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COMMENT='Question Bank';

--
-- Dumping data for table `a1_question_bank`
--

INSERT INTO `a1_question_bank` (`question_id`, `subject_id`, `department_id`, `category_id`, `question`, `opt1`, `opt2`, `opt3`, `opt4`, `correct_answer`, `isActive`, `inserted_timestamp`) VALUES
(17, 12, NULL, 1, 'A variable $word is set to “HELLO WORLD”, which of the following script returns in title case?', 'echo ucwords($word)', 'echo ucwords(strtolower($word)', 'echo ucfirst($word)', 'echo ucfirst(strtolower($word)', 'echo ucfirst(strtolower($word)', 1, '2016-05-28 11:54:14'),
(19, 12, NULL, 1, 'Which of the following is not a session function?', 'sesion_decode', 'session_destroy', 'session_id', 'session_pw', 'session_id', 1, '2016-05-28 11:57:04'),
(20, 12, NULL, 1, 'On failure of which statement the script execution stops displaying error/warning message?', 'include ()', 'require ()', 'Both of above', 'None of above', 'require ()', 1, '2016-05-28 11:58:23'),
(21, 12, NULL, 1, 'The most portable version of PHP tag that is compatible to embed in XML or XHTML too is:', '&lt;? ?&gt;', '&lt;script language=”php”&gt; &lt;/script&gt;', '&lt;% %&gt;', '&lt;?php ?&gt;', '&lt;?php ?&gt;', 1, '2016-05-28 11:59:18'),
(22, 12, NULL, 1, 'How to add 1 to the variable $count?', 'incr count;', '$count++;', '$count =+1;', 'incr $count;', '$count++;', 1, '2016-05-28 12:01:13'),
(25, 13, NULL, 1, 'Which of the following is true about variable naming conventions in JavaScript?', 'You should not use any of the JavaScript reserved keyword as variable name', 'JavaScript variable names should not start with a numeral (0-9).', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:01:15'),
(26, 13, NULL, 1, 'Which of the following is the correct syntax to create a cookie using JavaScript?', 'document.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'browser.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'window.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'navigator.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'document.cookie = \'key1 = value1; key2 = value2; expires = date\';', 1, '2016-05-29 07:01:39'),
(27, 13, NULL, 1, 'Which of the following type of variable is visible only within a function where it is defined?', 'global variable', 'local variable', 'Both of the above.', 'None of the above.', 'local variable', 1, '2016-05-29 07:02:05'),
(28, 13, NULL, 1, 'Which of the following function of Number object forces a number to display in exponential notation?', 'toExponential()', 'toFixed()', 'toPrecision()', 'toLocaleString()', 'toExponential()', 1, '2016-05-29 07:02:28'),
(29, 13, NULL, 1, 'Which of the following function of String object returns the character at the specified index?', 'charAt()', 'charCodeAt()', 'concat()', 'indexOf()', 'charAt()', 1, '2016-05-29 07:02:54'),
(30, 14, NULL, 1, 'Which of the following is correct about custom attributes in HTML5?', 'A custom data attribute starts with data- and would be named based on your requirement.', 'You would be able to get the values of these attributes using JavaScript APIs or CSS in similar way as you get for standard attributes.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:03:35'),
(31, 14, NULL, 1, 'How to delete a local storage data in HTML5?', 'To clear a local storage setting you would need to call localStorage.remove(\'key\'); where \'key\' is the key of the value you want to remove.', 'If you want to clear all settings, you need to call localStorage.clear() method.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:04:35'),
(32, 14, NULL, 1, 'Which of the following attribute specifies if the user can edit the element\'s content or not?', 'editable', 'contenteditable', 'contextmenu', 'content', 'contenteditable', 1, '2016-05-29 07:04:58'),
(33, 14, NULL, 1, 'Which of the following attribute triggers event when an element is dragged?', 'ondragleave', 'ondrag', 'ondragend', 'ondragenter', 'ondrag', 1, '2016-05-29 07:05:20'),
(34, 14, NULL, 1, 'Which of the following attribute triggers events when a form changes?', 'onchange', 'onedit', 'onformchange', 'onforminput', 'onformchange', 1, '2016-05-29 07:05:42'),
(35, 18, NULL, 1, 'Which of the following selector selects all paragraph elements with a lang attribute?', 'p[lang]', 'p[lang=&quot;fr&quot;]', 'p[lang~=&quot;fr&quot;]', 'p[lang|=&quot;fr&quot;]', 'p[lang]', 1, '2016-05-29 07:06:27'),
(36, 18, NULL, 1, 'Which of the following is a true about CSS style overriding?', 'Any inline style sheet takes highest priority. So, it will override any rule defined in tags or rules defined in any external style sheet file.', 'Any rule defined in tags will override rules defined in any external style sheet file.', 'Any rule defined in external style sheet file takes lowest priority, and rules defined in this file will be applied only when above two rules are not applicable.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:07:33'),
(37, 18, NULL, 1, 'Which of the following defines a measurement in screen pixels?', 'px', 'vh', 'vw', 'vmin', 'px', 1, '2016-05-29 07:07:54'),
(38, 18, NULL, 1, 'Which of the following property is used to control the scrolling of an image in the background?', 'background-attachment', 'background', 'background-repeat', 'background-position', 'background-attachment', 1, '2016-05-29 07:08:15'),
(39, 18, NULL, 1, 'Which of the following property is used to align the text of a document?', 'text-indent', 'text-align', 'text-decoration', 'text-transform', 'text-align', 1, '2016-05-29 07:08:37'),
(40, 18, NULL, 1, 'Which of the following property is used to set the width of an image border?', 'border', 'height', 'width', '-moz-opacity', 'border', 1, '2016-05-29 07:09:04'),
(41, 18, NULL, 1, 'Which of the following property of a table element allows browsers to speed up layout of a table by using the first width properties it comes across for the rest of a column rather than having to load the whole table before rendering it?', ':table-layout', ':border-spacing', ':caption-side', ':empty-cells', ':table-layout', 1, '2016-05-29 07:09:28'),
(42, 18, NULL, 1, 'Which of the following property changes the width of left border?', ':border-bottom-width', ':border-top-width', ':border-left-width', ':border-right-width', ':border-left-width', 1, '2016-05-29 07:09:59'),
(43, 18, NULL, 1, 'Which of the following property specifies whether a long point that wraps to a second line should align with the first line or start underneath the start of the marker of a list?', 'list-style-type', 'list-style-position', 'list-style-image', 'list-style', 'list-style-position', 1, '2016-05-29 07:10:20'),
(44, 18, NULL, 1, 'Which of the following defines a relative measurement for the height of a font in em spaces?', '%', 'cm', 'em', 'ex', 'em', 1, '2016-05-29 07:10:44'),
(45, 18, NULL, 1, 'Which of the following property is used to create a small-caps effect?', 'font-family', 'font-style', 'font-variant', 'font-weight', 'font-variant', 1, '2016-05-29 07:11:13'),
(46, 18, NULL, 1, 'Which of the following property is used to set the text direction?', 'color', 'direction', 'letter-spacing', 'word-spacing', 'direction', 1, '2016-05-29 07:11:33'),
(47, 18, NULL, 1, 'Which of the following property is used to control the flow and formatting of text?', 'white-space', 'text-shadow', 'text-decoration', 'text-transform', 'white-space', 1, '2016-05-29 07:11:53'),
(48, 15, NULL, 1, 'Which of the following is correct about Bootstrap?', 'Bootstrap\'s responsive CSS adjusts to Desktops,Tablets and Mobiles.', 'Provides a clean and uniform solution for building an interface for developers.', 'It contains beautiful and functional built-in components which are easy to customize.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:12:22'),
(49, 15, NULL, 1, 'Which of the following class styles a table as a nice basic table with stripes on rows?', '.table', '.table-striped', '.table-bordered', '.table-hover', '.table-striped', 1, '2016-05-29 07:12:45'),
(50, 15, NULL, 1, 'Which of the following class is required to be added to form tag to make it inline?', '.inline', '.form-inline', '.horizontal', 'None of the above.', '.form-inline', 1, '2016-05-29 07:13:05'),
(51, 15, NULL, 1, 'Which of the following bootstrap style can be used to customize .pagination links?', '.disabled, .active', '.pagination-active, .pagination-disabled', '.menu-active, .menu-disabled', 'None of the above.', '.disabled, .active', 1, '2016-05-29 07:13:31'),
(52, 15, NULL, 1, 'Using which of the following ways you can add header to a panel?', 'Use .panel-heading class to easily add a heading container to your panel.', 'Use any &lt;h1&gt;-&lt;h6&gt; with a .panel-title class to add a pre-styled heading.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:14:15'),
(53, 19, NULL, 1, 'Which of the following is correct about jQuery?', 'jQuery is a fast and concise JavaScript Library created by John Resig in 2006 with a nice motto - Write less, do more.', 'jQuery simplifies HTML document traversing, event handling, animating, and Ajax interactions for rapid web development.', 'jQuery is a JavaScript toolkit designed to simplify various tasks by writing less code.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:14:44'),
(54, 19, NULL, 1, 'Which built-in method calls a function for each element in the array?', 'while()', 'loop()', 'forEach()', 'None of the above.', 'forEach()', 1, '2016-05-29 07:15:04'),
(55, 19, NULL, 1, 'Which of the following jQuery selector selects all elements available in a DOM?', '$(\'*\')', '$(\'?\')', '$(\'#\')', 'None of the above.', '$(\'*\')', 1, '2016-05-29 07:15:24'),
(56, 19, NULL, 1, 'Which of the following jQuery method gets attributes of an element?', 'attr()', 'getAttr()', 'getAttributes()', 'None of the above.', 'attr()', 1, '2016-05-29 07:15:46'),
(57, 19, NULL, 1, 'Which of the following jQuery method set the value of an element?', 'setContent( val )', 'val( val )', 'setValue( val )', 'None of the above.', 'val( val )', 1, '2016-05-29 07:16:07'),
(58, 17, NULL, 1, 'What combination of technologies gives AJAX its name?', 'ASP and XAML', 'Asynchronous JavaScript and XML', 'Autonomic Computing and DHTML', 'Atlas and XML', 'Asynchronous JavaScript and XML', 1, '2016-05-29 07:16:41'),
(59, 17, NULL, 1, 'Which of these technologies is used by AJAX?', 'COBOL', 'Javascript', 'Pascal', 'C++', 'Javascript', 1, '2016-05-29 07:17:07'),
(60, 17, NULL, 1, 'How can we cancel the XMLHttpRequest in AJAX?', 'die()', 'cancel()', 'abort()', 'stop()', 'abort()', 1, '2016-05-29 07:17:39'),
(61, 17, NULL, 1, 'How many update panel can be used per page?', '1', 'As many as possible', '0', '9', 'As many as possible', 1, '2016-05-29 07:18:00'),
(62, 17, NULL, 1, 'Which of the following is not one of the protocols used by Ajax?', 'Passing values and function names through session variables', 'HTTP’s GET or POST', 'XMLHttpRequest for placing a request with the web server', 'Uses JSON to communicate between the client and server', 'Passing values and function names through session variables', 1, '2016-05-29 07:18:23'),
(63, 13, NULL, 1, 'Which of the following function of String object extracts a section of a string and returns a new string?', 'slice()', 'split()', 'replace()', 'search()', 'slice()', 1, '2016-05-29 07:18:50'),
(64, 13, NULL, 1, 'Which of the following function of String object returns the calling string value converted to upper case?', 'toLocaleUpperCase()', 'toUpperCase()', 'toString()', 'substring()', 'toUpperCase()', 1, '2016-05-29 07:19:12'),
(65, 13, NULL, 1, 'Which of the following function of Array object returns a new array comprised of this array joined with other array(s) and/or value(s)?', 'concat()', 'pop()', 'push()', 'some()', 'concat()', 1, '2016-05-29 07:19:30'),
(66, 13, NULL, 1, 'Which of the following function of Array object calls a function for each element in the array?', 'concat()', 'every()', 'filter()', 'forEach()', 'forEach()', 1, '2016-05-29 07:19:54'),
(67, 13, NULL, 1, 'Which of the following function of Array object removes the first element from an array and returns that element?', 'reverse()', 'shift()', 'slice()', 'some()', 'shift()', 1, '2016-05-29 07:20:12'),
(68, 13, NULL, 1, 'Inside which HTML element do we put the JavaScript?', '&lt;script href=&quot; abc.js&quot;&gt;', '&lt;script name=&quot; abc.js&quot;&gt;', '&lt;script src=&quot; abc.js&quot;&gt;', 'None of the above.', '&lt;script src=&quot; abc.js&quot;&gt;', 1, '2016-05-29 07:20:37'),
(69, 13, NULL, 1, 'Which is the correct way to write a JavaScript array?', 'var txt = new Array(1:&quot;tim&quot;,2:&quot;kim&quot;,3:&quot;jim&quot;)', 'var txt = new Array:1=(&quot;tim&quot;)2=(&quot;kim&quot;)3=(&quot;jim&quot;)', 'var txt = new Array(&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;)', 'var txt = new Array=&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;', 'var txt = new Array(&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;)', 1, '2016-05-29 07:21:04'),
(70, 13, NULL, 1, 'If para1 is the DOM object for a paragraph, what is the correct syntax to change the text within the paragraph?', 'para1=&quot;New Text&quot;', 'para1.value=&quot;New Text&quot;;', 'para1.firstChild.nodeValue= &quot;New Text&quot;;', 'para1.nodeValue=&quot;New Text&quot;;', 'para1.value=&quot;New Text&quot;;', 1, '2016-05-29 07:21:26'),
(71, 13, NULL, 1, 'Which of the following event fires when the form element loses the focus: &lt;button&gt;, &lt;input&gt;, &lt;label&gt;, &lt;select&gt;, &lt;textarea&gt;?', 'onfocus', 'onblur', 'onclick', 'ondblclick', 'onblur', 1, '2016-05-29 07:21:45'),
(72, 13, NULL, 1, 'The _______ method of an Array object adds and/or removes elements from an array.', 'reverse', 'shift', 'slice', 'splice', 'splice', 1, '2016-05-29 07:22:08'),
(80, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(83, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(84, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(85, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(86, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(87, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(88, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(89, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(90, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(91, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(92, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(93, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(94, 12, NULL, 1, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(95, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(96, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(97, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(98, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(99, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(100, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(101, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(102, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(103, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(104, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(105, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(106, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(107, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(108, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(109, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(111, 12, NULL, 2, 'what is tag p?', 'paragraf', 'div', 'link', 'content', 'paragraf', 1, '2018-11-10 08:40:30'),
(112, 12, NULL, 2, 'mjkajkajhjkjofeiahaka', 'jakla', 'jaoapod', 'ajiao', 'id', 'ajiao', 1, '2018-11-11 11:08:43'),
(113, 12, NULL, 2, 'مدیریت چیست؟', 'انجام امور', 'مدیریت زیر مجموعه', 'رسیدت به هدف', 'انجام تمام امور مدیریتی', 'انجام تمام امور مدیریتی', 1, '2018-11-16 20:49:50'),
(116, 12, NULL, 2, 'برای حذف جدول از کدام کلمه کلیدی استفاده می شود.', 'drop', 'delete', 'select', 'insert', 'drop', 1, '2019-01-07 08:03:41'),
(117, 12, NULL, 2, 'برای حذف جدول از کدام کلمه کلیدی استفاده می شود.', 'drop', 'delete', 'select', 'insert', 'drop', 1, '2019-01-07 08:04:46'),
(118, 12, NULL, 1, 'A variable $word is set to “HELLO WORLD”, which of the following script returns in title case?', 'echo ucwords($word)', 'echo ucwords(strtolower($word)', 'echo ucfirst($word)', 'echo ucfirst(strtolower($word)', 'echo ucfirst($word)', 1, '2016-05-28 11:54:14'),
(119, 12, NULL, 1, 'Which of the following is not a session function?', 'sesion_decode', 'session_destroy', 'session_id', 'session_pw', 'session_id', 1, '2016-05-28 11:57:04'),
(120, 12, NULL, 1, 'On failure of which statement the script execution stops displaying error/warning message?', 'include ()', 'require ()', 'Both of above', 'None of above', 'require ()', 1, '2016-05-28 11:58:23'),
(121, 12, NULL, 1, 'The most portable version of PHP tag that is compatible to embed in XML or XHTML too is:', '&lt;? ?&gt;', '&lt;script language=”php”&gt; &lt;/script&gt;', '&lt;% %&gt;', '&lt;?php ?&gt;', '&lt;?php ?&gt;', 1, '2016-05-28 11:59:18'),
(122, 12, NULL, 1, 'How to add 1 to the variable $count?', 'incr count;', '$count++;', '$count =+1;', 'incr $count;', '$count++;', 1, '2016-05-28 12:01:13'),
(123, 12, NULL, 1, 'How to add 1 to the variable $count?', 'incr count;', '$count++;', '$count =+1;', 'incr $count;', '$count++;', 1, '2016-05-28 12:01:13'),
(124, 12, NULL, 1, 'Which of the following is true about variable naming conventions in JavaScript?', 'You should not use any of the JavaScript reserved keyword as variable name', 'JavaScript variable names should not start with a numeral (0-9).', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:01:15'),
(125, 12, NULL, 1, 'Which of the following is the correct syntax to create a cookie using JavaScript?', 'document.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'browser.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'window.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'navigator.cookie = \'key1 = value1; key2 = value2; expires = date\';', 'document.cookie = \'key1 = value1; key2 = value2; expires = date\';', 1, '2016-05-29 07:01:39'),
(126, 12, NULL, 1, 'Which of the following type of variable is visible only within a function where it is defined?', 'global variable', 'local variable', 'Both of the above.', 'None of the above.', 'local variable', 1, '2016-05-29 07:02:05'),
(127, 12, NULL, 1, 'Which of the following function of Number object forces a number to display in exponential notation?', 'toExponential()', 'toFixed()', 'toPrecision()', 'toLocaleString()', 'toExponential()', 1, '2016-05-29 07:02:28'),
(128, 12, NULL, 2, 'Which of the following function of String object returns the character at the specified index?', 'charAt()', 'charCodeAt()', 'concat()', 'indexOf()', 'charAt()', 1, '2016-05-29 07:02:54'),
(129, 12, NULL, 2, 'Which of the following is correct about custom attributes in HTML5?', 'A custom data attribute starts with data- and would be named based on your requirement.', 'You would be able to get the values of these attributes using JavaScript APIs or CSS in similar way as you get for standard attributes.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:03:35'),
(130, 12, NULL, 2, 'How to delete a local storage data in HTML5?', 'To clear a local storage setting you would need to call localStorage.remove(\'key\'); where \'key\' is the key of the value you want to remove.', 'If you want to clear all settings, you need to call localStorage.clear() method.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:04:35'),
(131, 12, NULL, 2, 'Which of the following attribute specifies if the user can edit the element\'s content or not?', 'editable', 'contenteditable', 'contextmenu', 'content', 'contenteditable', 1, '2016-05-29 07:04:58'),
(132, 12, NULL, 1, 'Which of the following attribute triggers event when an element is dragged?', 'ondragleave', 'ondrag', 'ondragend', 'ondragenter', 'ondrag', 1, '2016-05-29 07:05:20'),
(133, 12, NULL, 1, 'Which of the following attribute triggers events when a form changes?', 'onchange', 'onedit', 'onformchange', 'onforminput', 'onformchange', 1, '2016-05-29 07:05:42'),
(134, 12, NULL, 1, 'Which of the following selector selects all paragraph elements with a lang attribute?', 'p[lang]', 'p[lang=&quot;fr&quot;]', 'p[lang~=&quot;fr&quot;]', 'p[lang|=&quot;fr&quot;]', 'p[lang]', 1, '2016-05-29 07:06:27'),
(135, 12, NULL, 1, 'Which of the following is a true about CSS style overriding?', 'Any inline style sheet takes highest priority. So, it will override any rule defined in tags or rules defined in any external style sheet file.', 'Any rule defined in tags will override rules defined in any external style sheet file.', 'Any rule defined in external style sheet file takes lowest priority, and rules defined in this file will be applied only when above two rules are not applicable.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:07:33'),
(136, 12, NULL, 1, 'Which of the following defines a measurement in screen pixels?', 'px', 'vh', 'vw', 'vmin', 'px', 1, '2016-05-29 07:07:54'),
(137, 12, NULL, 1, 'Which of the following property is used to control the scrolling of an image in the background?', 'background-attachment', 'background', 'background-repeat', 'background-position', 'background-attachment', 1, '2016-05-29 07:08:15'),
(138, 12, NULL, 1, 'Which of the following property is used to align the text of a document?', 'text-indent', 'text-align', 'text-decoration', 'text-transform', 'text-align', 1, '2016-05-29 07:08:37'),
(139, 12, NULL, 1, 'Which of the following property is used to align the text of a document?', 'text-indent', 'text-align', 'text-decoration', 'text-transform', 'text-align', 1, '2016-05-29 07:08:37'),
(140, 12, NULL, 1, 'Which of the following property is used to create a small-caps effect?', 'font-family', 'font-style', 'font-variant', 'font-weight', 'font-variant', 1, '2016-05-29 07:11:13'),
(141, 12, NULL, 1, 'Which of the following property is used to set the text direction?', 'color', 'direction', 'letter-spacing', 'word-spacing', 'direction', 1, '2016-05-29 07:11:33'),
(142, 12, NULL, 1, 'Which of the following property is used to control the flow and formatting of text?', 'white-space', 'text-shadow', 'text-decoration', 'text-transform', 'white-space', 1, '2016-05-29 07:11:53'),
(143, 12, NULL, 1, 'Which of the following is correct about Bootstrap?', 'Bootstrap\'s responsive CSS adjusts to Desktops,Tablets and Mobiles.', 'Provides a clean and uniform solution for building an interface for developers.', 'It contains beautiful and functional built-in components which are easy to customize.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:12:22'),
(144, 12, NULL, 1, 'Which of the following class styles a table as a nice basic table with stripes on rows?', '.table', '.table-striped', '.table-bordered', '.table-hover', '.table-striped', 1, '2016-05-29 07:12:45'),
(145, 12, NULL, 1, 'Which of the following class is required to be added to form tag to make it inline?', '.inline', '.form-inline', '.horizontal', 'None of the above.', '.form-inline', 1, '2016-05-29 07:13:05'),
(146, 12, NULL, 1, 'Which of the following bootstrap style can be used to customize .pagination links?', '.disabled, .active', '.pagination-active, .pagination-disabled', '.menu-active, .menu-disabled', 'None of the above.', '.disabled, .active', 1, '2016-05-29 07:13:31'),
(147, 12, NULL, 1, 'Using which of the following ways you can add header to a panel?', 'Use .panel-heading class to easily add a heading container to your panel.', 'Use any &lt;h1&gt;-&lt;h6&gt; with a .panel-title class to add a pre-styled heading.', 'Both of the above.', 'None of the above.', 'Both of the above.', 1, '2016-05-29 07:14:15'),
(148, 12, NULL, 1, 'Which of the following is correct about jQuery?', 'jQuery is a fast and concise JavaScript Library created by John Resig in 2006 with a nice motto - Write less, do more.', 'jQuery simplifies HTML document traversing, event handling, animating, and Ajax interactions for rapid web development.', 'jQuery is a JavaScript toolkit designed to simplify various tasks by writing less code.', 'All of the above.', 'All of the above.', 1, '2016-05-29 07:14:44'),
(149, 12, NULL, 1, 'Which built-in method calls a function for each element in the array?', 'while()', 'loop()', 'forEach()', 'None of the above.', 'forEach()', 1, '2016-05-29 07:15:04'),
(150, 12, NULL, 1, 'Which of the following jQuery selector selects all elements available in a DOM?', '$(\'*\')', '$(\'?\')', '$(\'#\')', 'None of the above.', '$(\'*\')', 1, '2016-05-29 07:15:24'),
(151, 12, NULL, 1, 'Which of the following jQuery method gets attributes of an element?', 'attr()', 'getAttr()', 'getAttributes()', 'None of the above.', 'attr()', 1, '2016-05-29 07:15:46'),
(152, 12, NULL, 1, 'Which of the following jQuery method set the value of an element?', 'setContent( val )', 'val( val )', 'setValue( val )', 'None of the above.', 'val( val )', 1, '2016-05-29 07:16:07'),
(153, 12, NULL, 1, 'What combination of technologies gives AJAX its name?', 'ASP and XAML', 'Asynchronous JavaScript and XML', 'Autonomic Computing and DHTML', 'Atlas and XML', 'Asynchronous JavaScript and XML', 1, '2016-05-29 07:16:41'),
(154, 12, NULL, 1, 'Which of these technologies is used by AJAX?', 'COBOL', 'Javascript', 'Pascal', 'C++', 'Javascript', 1, '2016-05-29 07:17:07'),
(155, 12, NULL, 1, 'How can we cancel the XMLHttpRequest in AJAX?', 'die()', 'cancel()', 'abort()', 'stop()', 'abort()', 1, '2016-05-29 07:17:39'),
(156, 12, NULL, 1, 'How many update panel can be used per page?', '1', 'As many as possible', '0', '9', 'As many as possible', 1, '2016-05-29 07:18:00'),
(157, 12, NULL, 1, 'Which of the following is not one of the protocols used by Ajax?', 'Passing values and function names through session variables', 'HTTP’s GET or POST', 'XMLHttpRequest for placing a request with the web server', 'Uses JSON to communicate between the client and server', 'Passing values and function names through session variables', 1, '2016-05-29 07:18:23'),
(158, 12, NULL, 1, 'Which of the following function of String object extracts a section of a string and returns a new string?', 'slice()', 'split()', 'replace()', 'search()', 'slice()', 1, '2016-05-29 07:18:50'),
(159, 12, NULL, 1, 'Which of the following function of String object returns the calling string value converted to upper case?', 'toLocaleUpperCase()', 'toUpperCase()', 'toString()', 'substring()', 'toUpperCase()', 1, '2016-05-29 07:19:12'),
(160, 12, NULL, 1, 'Which of the following function of Array object returns a new array comprised of this array joined with other array(s) and/or value(s)?', 'concat()', 'pop()', 'push()', 'some()', 'concat()', 1, '2016-05-29 07:19:30'),
(161, 12, NULL, 1, 'Which of the following function of Array object calls a function for each element in the array?', 'concat()', 'every()', 'filter()', 'forEach()', 'forEach()', 1, '2016-05-29 07:19:54'),
(162, 12, NULL, 1, 'Which of the following function of Array object removes the first element from an array and returns that element?', 'reverse()', 'shift()', 'slice()', 'some()', 'shift()', 1, '2016-05-29 07:20:12'),
(163, 12, NULL, 1, 'Inside which HTML element do we put the JavaScript?', '&lt;script href=&quot; abc.js&quot;&gt;', '&lt;script name=&quot; abc.js&quot;&gt;', '&lt;script src=&quot; abc.js&quot;&gt;', 'None of the above.', '&lt;script src=&quot; abc.js&quot;&gt;', 1, '2016-05-29 07:20:37'),
(164, 12, NULL, 1, 'Which is the correct way to write a JavaScript array?', 'var txt = new Array(1:&quot;tim&quot;,2:&quot;kim&quot;,3:&quot;jim&quot;)', 'var txt = new Array:1=(&quot;tim&quot;)2=(&quot;kim&quot;)3=(&quot;jim&quot;)', 'var txt = new Array(&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;)', 'var txt = new Array=&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;', 'var txt = new Array(&quot;tim&quot;,&quot;kim&quot;,&quot;jim&quot;)', 1, '2016-05-29 07:21:04'),
(165, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(166, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(167, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(168, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(169, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(170, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(171, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(172, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(173, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(174, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(175, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(176, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(177, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(178, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(179, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(180, 12, NULL, 2, 'what is tag p?', 'paragraf', 'div', 'link', 'content', 'paragraf', 1, '2018-11-10 08:40:30'),
(181, 12, NULL, 2, 'mjkajkajhjkjofeiahaka', 'jakla', 'jaoapod', 'ajiao', 'id', 'ajiao', 1, '2018-11-11 11:08:43'),
(182, 12, NULL, 2, 'مدیریت چیست؟', 'انجام امور', 'مدیریت زیر مجموعه', 'رسیدت به هدف', 'انجام تمام امور مدیریتی', 'انجام تمام امور مدیریتی', 1, '2018-11-16 20:49:50'),
(183, 12, NULL, 2, 'برای حذف جدول از کدام کلمه کلیدی استفاده می شود.', 'drop', 'delete', 'select', 'insert', 'drop', 1, '2019-01-07 08:03:41'),
(184, 12, NULL, 2, 'برای حذف جدول از کدام کلمه کلیدی استفاده می شود.', 'drop', 'delete', 'select', 'insert', 'drop', 1, '2019-01-07 08:04:46'),
(185, 12, NULL, 1, 'A variable $word is set to “HELLO WORLD”, which of the following script returns in title case?', 'echo ucwords($word)', 'echo ucwords(strtolower($word)', 'echo ucfirst($word)', 'echo ucfirst(strtolower($word)', 'echo ucfirst($word)', 1, '2016-05-28 11:54:14'),
(186, 12, NULL, 1, 'Which of the following is not a session function?', 'sesion_decode', 'session_destroy', 'session_id', 'session_pw', 'session_id', 1, '2016-05-28 11:57:04'),
(187, 12, NULL, 1, 'On failure of which statement the script execution stops displaying error/warning message?', 'include ()', 'require ()', 'Both of above', 'None of above', 'require ()', 1, '2016-05-28 11:58:23'),
(188, 12, NULL, 1, 'The most portable version of PHP tag that is compatible to embed in XML or XHTML too is:', '&lt;? ?&gt;', '&lt;script language=”php”&gt; &lt;/script&gt;', '&lt;% %&gt;', '&lt;?php ?&gt;', '&lt;?php ?&gt;', 1, '2016-05-28 11:59:18'),
(189, 12, NULL, 1, 'How to add 1 to the variable $count?', 'incr count;', '$count++;', '$count =+1;', 'incr $count;', '$count++;', 1, '2016-05-28 12:01:13'),
(190, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(191, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(192, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(193, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(194, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(195, 12, NULL, 2, 'The left associative dot operator (.) is used in PHP for', 'multiplication', 'concatenation', 'separate object and its member', 'delimiter', 'separate object and its member', 1, '2016-05-28 07:14:03'),
(200, 33, NULL, 1, 'بست کارشناس دیتابس', 'بست اول', 'بست دوم', 'بست سوم', 'بست چهارم', 'بست دوم', 1, '2019-01-13 06:00:01'),
(201, 12, 1, 2, 'سوال منابع بشری', 'بست اول', 'بست دوم', 'بست سوم', 'بست چهارم', 'بست دوم', 1, '2019-01-13 06:22:05'),
(202, 33, 1, 1, 'تست بست کارشناس دیتابس', 'تست ۱', 'تست ۲', 'تست ۳', 'تست ۴', 'تست ۱', 1, '2019-01-13 06:45:36'),
(203, 34, 0, 2, 'سوال مدیریت', 'مدیریت اول', 'مدیریت دوم', 'مدیریت سوم', 'مدیریت چهارم', 'مدیریت دوم', 1, '2019-01-13 11:00:51'),
(204, 34, 0, 2, 'سوال مدیریت', 'مدیریت اول', 'مدیریت دوم', 'مدیریت سوم', 'مدیریت چهارم', 'مدیریت دوم', 1, '2019-01-13 11:01:39'),
(205, 33, 1, 1, 'کارشناس دیتابس تست', 'دیتابس1', 'دیتابس2', 'دیتابس3', 'دیتابس4', 'دیتابس2', 1, '2019-01-13 11:09:49'),
(206, 33, 1, 0, 'تست کتگوری', 'تست ۱', 'تست ۲', 'تست ۳', 'تست۴', 'تست ۲', 1, '2019-01-18 20:34:33'),
(207, 12, 1, 2, 'test category', 'test aval', 'test dovom', 'test sevom', 'test chaharom', 'test dovom', 1, '2019-01-19 10:17:26'),
(208, 12, 1, 2, 'test category', 'test aval', 'test dovom', 'test sevom', 'test chaharom', 'test dovom', 1, '2019-01-19 10:18:48'),
(209, 12, 1, 2, 'test category', 'test aval', 'test dovom', 'test sevom', 'test chaharom', 'test dovom', 1, '2019-01-19 10:19:29'),
(210, 12, 1, 2, 'test category', 'test aval', 'test dovom', 'test sevom', 'test chaharom', 'test dovom', 1, '2019-01-19 10:23:26'),
(211, 12, 1, 1, 'test department', 'test1 department', 'test2 department', 'test3 department', 'test4 department', 'test2 department', 1, '2019-01-19 10:24:28'),
(212, 12, 1, 1, 'test department', 'test1 department', 'test2 department', 'test3 department', 'test4 department', 'test2 department', 1, '2019-01-19 10:28:52'),
(213, 12, 1, 1, 'test department', 'test1 department', 'test2 department', 'test3 department', 'test4 department', 'test2 department', 1, '2019-01-19 10:31:39');

-- --------------------------------------------------------

--
-- Table structure for table `a1_subjects`
--

CREATE TABLE `a1_subjects` (
  `subject_id` bigint(11) UNSIGNED NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8 NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deputy_id` int(11) NOT NULL DEFAULT '0',
  `department_id` int(11) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Subject list';

--
-- Dumping data for table `a1_subjects`
--

INSERT INTO `a1_subjects` (`subject_id`, `subject`, `inserted_timestamp`, `deputy_id`, `department_id`) VALUES
(19, 'jQUERY', '2016-05-28 11:41:28', 1, 0),
(18, 'CSS', '2016-05-28 11:41:22', 1, 0),
(17, 'AJAX', '2016-05-28 11:41:16', 1, 0),
(15, 'BOOTSTRAP', '2016-05-28 11:41:08', 6, 0),
(13, 'jVASCRIPT', '2016-05-28 11:40:43', 6, 0),
(12, 'php', '2016-05-28 10:49:23', 1, 1),
(32, 'منابع بشریی', '2018-11-19 04:46:27', 7, 0),
(33, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(34, 'بستتتتت', '2019-01-09 07:42:08', 0, 0),
(35, 'امور جنسی تست', '2019-01-13 05:10:08', 10, 0),
(36, 'بدون ریاست', '2019-01-13 05:10:23', 0, 1),
(37, 'همراه معاونیت و ریاس', '2019-01-13 05:10:49', 6, 2),
(39, 'TESTTTTT', '2019-01-14 04:18:37', 6, 2),
(40, 'TEST BY ME', '2019-01-18 15:33:42', 0, 1),
(42, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(44, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(45, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(46, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(47, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(48, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(50, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1),
(51, 'کارشناس دیتابس', '2019-01-06 05:57:33', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `a1_users`
--

CREATE TABLE `a1_users` (
  `ID` bigint(20) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `emailID` varchar(255) CHARACTER SET utf8 NOT NULL,
  `gender` enum('F','M') NOT NULL,
  `hashpass` varchar(255) CHARACTER SET utf8 NOT NULL,
  `user_role` enum('admin','user') CHARACTER SET utf8 NOT NULL DEFAULT 'user',
  `subject_id` bigint(20) NOT NULL,
  `department_id` int(11) NOT NULL,
  `deputy_id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `islogin` int(1) NOT NULL DEFAULT '0',
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Registration table';

--
-- Dumping data for table `a1_users`
--

INSERT INTO `a1_users` (`ID`, `name`, `emailID`, `gender`, `hashpass`, `user_role`, `subject_id`, `department_id`, `deputy_id`, `exam_id`, `islogin`, `inserted_timestamp`) VALUES
(14, 'test', 'test6@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2018-11-07 07:00:40'),
(13, 'test', 'test5@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:10:52'),
(12, 'test', 'test4@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:09:59'),
(11, 'test', 'test3@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:08:35'),
(10, 'test', 'test2@test.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:06:18'),
(9, 'test', 'test1@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 09:54:41'),
(8, 'Sediqa Mousavi', 'hr@nsia.gov.af', '', 'test@12345', 'admin', 0, 0, 0, 0, 0, '2019-01-18 20:18:35'),
(44, 'Farin', 'farin@gmail.com', 'M', 'rLQLzwfJ', 'user', 12, 1, 1, 0, 0, '2019-01-18 03:50:56'),
(15, 'test', 'test7@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:18:15'),
(16, 'test', 'test8@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:20:44'),
(17, 'test', 'test9@gmail.com', '', 'daef4953b9783365cad6615223720506cc46c5167cd16ab500fa597aa08ff964eb24fb19687f34d7665f778fcb6c5358fc0a5b81e1662cf90f73a2671c53f991', 'admin', 0, 0, 0, 0, 0, '2016-05-28 10:37:28'),
(19, 'sediqa', 'sediqa@gmail.com', 'F', 'sediqa123', 'user', 12, 0, 1, 8, 1, '2019-01-19 09:54:17'),
(45, 'حمید', 'hamid@gmail.com', 'M', '5w6y6ek6', 'user', 36, 1, 0, 7, 0, '2019-01-18 04:39:45'),
(24, 'zahra', 'zahra12@gmail.com', '', 'f38a8c0a080d558ba0b89dcffb05c4cac06804ed790fc0bec1e9b3a0cc2ba3964888074c03a676bf0b8a6da8fe8c07af6674f6c1ff17e0cbfe5eabe108df26d4', 'user', 17, 0, 0, 0, 0, '2018-11-18 14:41:49'),
(27, 'احمد علی حسین', 'ahma.hussaini@gmail.com', '', 'fa585d89c851dd338a70dcf535aa2a92fee7836dd6aff1226583e88e0996293f16bc009c652826e0fc5c706695a03cddce372f139eff4d13959da6f1f5d3eabe', 'user', 15, 0, 0, 0, 0, '2019-01-06 09:09:47'),
(30, 'زهرا', 'zahrarahimi@gmail.com', '', 'fa585d89c851dd338a70dcf535aa2a92fee7836dd6aff1226583e88e0996293f16bc009c652826e0fc5c706695a03cddce372f139eff4d13959da6f1f5d3eabe', 'user', 13, 0, 0, 0, 0, '2018-11-18 10:49:03'),
(32, 'asghar', 'asghar@gmail.com', '', 'fa585d89c851dd338a70dcf535aa2a92fee7836dd6aff1226583e88e0996293f16bc009c652826e0fc5c706695a03cddce372f139eff4d13959da6f1f5d3eabe', 'user', 17, 0, 0, 0, 0, '2018-11-18 10:49:08'),
(34, 'shakiba', 'shakiba@gmail.com', '', 'fa585d89c851dd338a70dcf535aa2a92fee7836dd6aff1226583e88e0996293f16bc009c652826e0fc5c706695a03cddce372f139eff4d13959da6f1f5d3eabe', 'user', 15, 0, 0, 0, 0, '2018-11-18 10:59:25'),
(37, 'صدیقه', 'sediqa11@gmail.com', '', 'sediqa123', 'user', 12, 1, 1, 0, 0, '2019-01-06 10:53:35'),
(38, 'احمد', 'ahmad@gmail.com', '', 'QiToWSUo', 'user', 13, 2, 6, 0, 0, '2019-01-06 11:02:42'),
(40, 'ahmadali', 'ahmadali@gmail.com', 'M', 'JBarh1ZL', 'user', 12, 1, 1, 0, 0, '2019-01-09 05:06:11'),
(41, 'Reza', 'reza@gmail.com', 'M', 'vWHFeC9v', 'user', 17, 1, 1, 0, 0, '2019-01-09 05:11:09'),
(42, 'reza hussaini', 'reza2233@gmail.com', 'M', 'Ns5z0o52', 'user', 12, 1, 1, 0, 1, '2019-01-17 18:09:49'),
(43, 'mahdi hussaini', 'hussaini@gmail.com', 'M', 'uoUvfouV', 'user', 34, 0, 0, 0, 0, '2019-01-15 06:15:45'),
(46, 'akbar', 'akbar@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(47, 'mahmood', 'mahmood13@gmail.com', 'M', 'zPAHdoJa47', 'user', 12, 1, 1, 8, 0, '2019-01-18 18:03:48'),
(48, 'shaqayeq', 'shaqoo@gmail.com', 'F', '9Z6PqVWB48', 'user', 12, 1, 1, 8, 0, '2019-01-18 19:13:30'),
(49, 'akbar', 'akbar1@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(50, 'akbar', 'akbar2@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(51, 'akbar', 'akbar3@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(52, 'akbar', 'akbar4@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(53, 'akbar', 'akbar5@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(54, 'akbar', 'akbar6@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(55, 'akbar', 'akbar7@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(56, 'akbar', 'akbar8@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(57, 'akbar', 'akbar9@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(58, 'akbar', 'akbar10@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11'),
(59, 'akbar', 'akbar11@gmail.com', 'M', 'akbarffffff46', 'user', 12, 1, 1, 8, 0, '2019-01-18 11:38:11');

-- --------------------------------------------------------

--
-- Table structure for table `a1_users_result`
--

CREATE TABLE `a1_users_result` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_id` bigint(20) NOT NULL,
  `score` int(11) NOT NULL,
  `scoreDes` int(11) NOT NULL DEFAULT '0',
  `subject` varchar(255) NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `a1_users_result`
--

INSERT INTO `a1_users_result` (`id`, `user_id`, `quiz_id`, `score`, `scoreDes`, `subject`, `inserted_timestamp`) VALUES
(12, 19, 1501201919, 27, 10, 'php', '2019-01-15 11:03:50'),
(13, 19, 1901201919, 5, 0, 'php', '2019-01-19 07:53:27'),
(14, 19, 1901201919, 7, 0, 'php', '2019-01-19 09:54:17');

-- --------------------------------------------------------

--
-- Table structure for table `a1_user_answers`
--

CREATE TABLE `a1_user_answers` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `quiz_id` bigint(20) NOT NULL,
  `question_id` bigint(20) NOT NULL,
  `user_answer` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `correct_answer` varchar(1000) CHARACTER SET utf8 NOT NULL,
  `inserted_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `a1_user_answers`
--

INSERT INTO `a1_user_answers` (`id`, `user_id`, `quiz_id`, `question_id`, `user_answer`, `correct_answer`, `inserted_timestamp`) VALUES
(571, 19, 1501201919, 124, 'JavaScript variable names should not start with a numeral (0-9).', 'Both of the above.', '2019-01-15 10:59:51'),
(572, 19, 1501201919, 145, 'None of the above.', '.form-inline', '2019-01-15 11:00:08'),
(573, 19, 1501201919, 153, 'Asynchronous JavaScript and XML', 'Asynchronous JavaScript and XML', '2019-01-15 11:00:09'),
(574, 19, 1501201919, 138, 'text-align', 'text-align', '2019-01-15 11:00:10'),
(575, 19, 1501201919, 137, 'background-repeat', 'background-attachment', '2019-01-15 11:00:12'),
(576, 19, 1501201919, 85, 'separate object and its member', 'separate object and its member', '2019-01-15 11:00:13'),
(577, 19, 1501201919, 143, 'Provides a clean and uniform solution for building an interface for developers.', 'All of the above.', '2019-01-15 11:00:15'),
(578, 19, 1501201919, 186, 'session_id', 'session_id', '2019-01-15 11:00:16'),
(579, 19, 1501201919, 21, '<script language=”php”> </script>', '<?php ?>', '2019-01-15 11:00:38'),
(580, 19, 1501201919, 139, 'text-align', 'text-align', '2019-01-15 11:00:40'),
(581, 19, 1501201919, 157, 'HTTP’s GET or POST', 'Passing values and function names through session variables', '2019-01-15 11:00:42'),
(582, 19, 1501201919, 146, '.pagination-active, .pagination-disabled', '.disabled, .active', '2019-01-15 11:00:43'),
(583, 19, 1501201919, 84, 'concatenation', 'separate object and its member', '2019-01-15 11:00:45'),
(584, 19, 1501201919, 121, '<% %>', '<?php ?>', '2019-01-15 11:00:46'),
(585, 19, 1501201919, 158, 'replace()', 'slice()', '2019-01-15 11:00:48'),
(586, 19, 1501201919, 161, 'filter()', 'forEach()', '2019-01-15 11:00:50'),
(587, 19, 1501201919, 83, 'separate object and its member', 'separate object and its member', '2019-01-15 11:00:53'),
(588, 19, 1501201919, 90, 'separate object and its member', 'separate object and its member', '2019-01-15 11:00:54'),
(589, 19, 1501201919, 162, 'shift()', 'shift()', '2019-01-15 11:00:56'),
(590, 19, 1501201919, 185, 'echo ucwords(strtolower($word)', 'echo ucfirst($word)', '2019-01-15 11:00:58'),
(591, 19, 1501201919, 152, 'val( val )', 'val( val )', '2019-01-15 11:01:01'),
(592, 19, 1501201919, 148, 'jQuery is a JavaScript toolkit designed to simplify various tasks by writing less code.', 'All of the above.', '2019-01-15 11:01:02'),
(593, 19, 1501201919, 22, '$count++;', '$count++;', '2019-01-15 11:01:03'),
(594, 19, 1501201919, 189, '$count++;', '$count++;', '2019-01-15 11:01:05'),
(595, 19, 1501201919, 132, 'ondragend', 'ondrag', '2019-01-15 11:01:06'),
(596, 19, 1501201919, 140, 'font-variant', 'font-variant', '2019-01-15 11:01:08'),
(597, 19, 1501201919, 133, 'onedit', 'onformchange', '2019-01-15 11:01:09'),
(598, 19, 1501201919, 91, 'concatenation', 'separate object and its member', '2019-01-15 11:01:11'),
(599, 19, 1501201919, 20, 'Both of above', 'require ()', '2019-01-15 11:01:12'),
(600, 19, 1501201919, 164, 'var txt = new Array(\"tim\",\"kim\",\"jim\")', 'var txt = new Array(\"tim\",\"kim\",\"jim\")', '2019-01-15 11:01:13'),
(601, 19, 1501201919, 93, 'separate object and its member', 'separate object and its member', '2019-01-15 11:01:15'),
(602, 19, 1501201919, 160, 'push()', 'concat()', '2019-01-15 11:01:16'),
(603, 19, 1501201919, 123, '$count =+1;', '$count++;', '2019-01-15 11:01:18'),
(604, 19, 1501201919, 94, 'separate object and its member', 'separate object and its member', '2019-01-15 11:01:21'),
(605, 19, 1501201919, 122, 'incr count;', '$count++;', '2019-01-15 11:01:24'),
(606, 19, 1501201919, 80, 'separate object and its member', 'separate object and its member', '2019-01-15 11:01:26'),
(607, 19, 1501201919, 88, 'concatenation', 'separate object and its member', '2019-01-15 11:01:27'),
(608, 19, 1501201919, 156, '0', 'As many as possible', '2019-01-15 11:01:29'),
(609, 19, 1501201919, 141, 'letter-spacing', 'direction', '2019-01-15 11:01:30'),
(610, 19, 1501201919, 17, 'echo ucwords(strtolower($word)', 'echo ucfirst($word)', '2019-01-15 11:01:32'),
(611, 19, 1501201919, 188, '<script language=”php”> </script>', '<?php ?>', '2019-01-15 11:01:36'),
(612, 19, 1501201919, 120, 'require ()', 'require ()', '2019-01-15 11:01:38'),
(613, 19, 1501201919, 89, 'separate object and its member', 'separate object and its member', '2019-01-15 11:01:40'),
(614, 19, 1501201919, 119, 'session_id', 'session_id', '2019-01-15 11:01:43'),
(615, 19, 1501201919, 151, 'getAttributes()', 'attr()', '2019-01-15 11:01:46'),
(616, 19, 1501201919, 136, 'vw', 'px', '2019-01-15 11:01:48'),
(617, 19, 1501201919, 126, 'None of the above.', 'local variable', '2019-01-15 11:01:49'),
(618, 19, 1501201919, 155, 'cancel()', 'abort()', '2019-01-15 11:01:51'),
(619, 19, 1501201919, 142, 'text-decoration', 'white-space', '2019-01-15 11:01:53'),
(620, 19, 1501201919, 154, 'Javascript', 'Javascript', '2019-01-15 11:01:54'),
(621, 19, 1501201919, 159, 'toUpperCase()', 'toUpperCase()', '2019-01-15 11:01:56'),
(622, 19, 1501201919, 92, 'separate object and its member', 'separate object and its member', '2019-01-15 11:01:57'),
(623, 19, 1501201919, 86, 'concatenation', 'separate object and its member', '2019-01-15 11:02:02'),
(624, 19, 1501201919, 134, 'p[lang=\"fr\"]', 'p[lang]', '2019-01-15 11:02:03'),
(625, 19, 1501201919, 135, 'Any rule defined in external style sheet file takes lowest priority, and rules defined in this file will be applied only when above two rules are not applicable.', 'All of the above.', '2019-01-15 11:02:05'),
(626, 19, 1501201919, 149, 'forEach()', 'forEach()', '2019-01-15 11:02:06'),
(627, 19, 1501201919, 87, 'multiplication', 'separate object and its member', '2019-01-15 11:02:08'),
(628, 19, 1501201919, 127, 'toFixed()', 'toExponential()', '2019-01-15 11:02:09'),
(629, 19, 1501201919, 187, 'require ()', 'require ()', '2019-01-15 11:02:12'),
(630, 19, 1501201919, 112, 'jakla', 'ajiao', '2019-01-15 11:02:15'),
(631, 19, 1501201919, 172, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:17'),
(632, 19, 1501201919, 176, 'concatenation', 'separate object and its member', '2019-01-15 11:02:18'),
(633, 19, 1501201919, 179, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:21'),
(634, 19, 1501201919, 116, 'select', 'drop', '2019-01-15 11:02:23'),
(635, 19, 1501201919, 102, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:24'),
(636, 19, 1501201919, 99, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:26'),
(637, 19, 1501201919, 128, 'concat()', 'charAt()', '2019-01-15 11:02:27'),
(638, 19, 1501201919, 107, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:29'),
(639, 19, 1501201919, 169, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:30'),
(640, 19, 1501201919, 170, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:32'),
(641, 19, 1501201919, 101, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:34'),
(642, 19, 1501201919, 184, 'select', 'drop', '2019-01-15 11:02:35'),
(643, 19, 1501201919, 129, 'Both of the above.', 'Both of the above.', '2019-01-15 11:02:37'),
(644, 19, 1501201919, 181, 'ajiao', 'ajiao', '2019-01-15 11:02:39'),
(645, 19, 1501201919, 100, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:41'),
(646, 19, 1501201919, 195, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:43'),
(647, 19, 1501201919, 167, 'delimiter', 'separate object and its member', '2019-01-15 11:02:44'),
(648, 19, 1501201919, 190, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:46'),
(649, 19, 1501201919, 192, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:47'),
(650, 19, 1501201919, 193, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:55'),
(651, 19, 1501201919, 95, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:56'),
(652, 19, 1501201919, 173, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:57'),
(653, 19, 1501201919, 103, 'separate object and its member', 'separate object and its member', '2019-01-15 11:02:59'),
(654, 19, 1501201919, 104, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:00'),
(655, 19, 1501201919, 98, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:01'),
(656, 19, 1501201919, 166, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:03'),
(657, 19, 1501201919, 97, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:06'),
(658, 19, 1501201919, 111, 'link', 'paragraf', '2019-01-15 11:03:07'),
(659, 19, 1501201919, 175, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:09'),
(660, 19, 1501201919, 183, 'select', 'drop', '2019-01-15 11:03:12'),
(661, 19, 1501201919, 131, 'contextmenu', 'contenteditable', '2019-01-15 11:03:13'),
(662, 19, 1501201919, 108, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:15'),
(663, 19, 1501201919, 105, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:16'),
(664, 19, 1501201919, 201, 'بست دوم', 'بست دوم', '2019-01-15 11:03:18'),
(665, 19, 1501201919, 194, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:20'),
(666, 19, 1501201919, 168, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:21'),
(667, 19, 1501201919, 177, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:23'),
(668, 19, 1501201919, 178, 'separate object and its member', 'separate object and its member', '2019-01-15 11:03:24'),
(669, 19, 1501201919, 96, 'concatenation', 'separate object and its member', '2019-01-15 11:03:26'),
(670, 19, 1801201919, 127, 'toFixed()', 'toExponential()', '2019-01-18 02:03:52'),
(671, 19, 1801201919, 127, 'toPrecision()', 'toExponential()', '2019-01-18 02:16:10'),
(672, 19, 1901201919, 19, 'session_destroy', 'session_id', '2019-01-19 09:13:07'),
(673, 19, 1901201919, 93, 'multiplication', 'separate object and its member', '2019-01-19 09:30:31'),
(674, 19, 1901201919, 93, 'concatenation', 'separate object and its member', '2019-01-19 09:30:49'),
(675, 19, 1901201919, 159, 'toUpperCase()', 'toUpperCase()', '2019-01-19 09:31:00'),
(676, 19, 1901201919, 123, '$count++;', '$count++;', '2019-01-19 09:43:58'),
(677, 19, 1901201919, 155, 'die()', 'abort()', '2019-01-19 09:44:51'),
(678, 19, 1901201919, 134, 'p[lang=\"fr\"]', 'p[lang]', '2019-01-19 09:46:37'),
(679, 19, 1901201919, 156, '1', 'As many as possible', '2019-01-19 09:48:55'),
(680, 19, 1901201919, 85, 'multiplication', 'separate object and its member', '2019-01-19 09:49:08'),
(681, 19, 1901201919, 83, 'multiplication', 'separate object and its member', '2019-01-19 09:49:18'),
(682, 19, 1901201919, 186, 'sesion_decode', 'session_id', '2019-01-19 09:49:21'),
(683, 19, 1901201919, 91, 'concatenation', 'separate object and its member', '2019-01-19 09:50:41'),
(684, 19, 1901201919, 152, 'val( val )', 'val( val )', '2019-01-19 09:50:43'),
(685, 19, 1901201919, 120, 'Both of above', 'require ()', '2019-01-19 09:50:47'),
(686, 19, 1901201919, 154, 'Pascal', 'Javascript', '2019-01-19 09:50:49'),
(687, 19, 1901201919, 122, 'incr count;', '$count++;', '2019-01-19 09:50:54'),
(688, 19, 1901201919, 85, 'concatenation', 'separate object and its member', '2019-01-19 09:50:56'),
(689, 19, 1901201919, 83, 'multiplication', 'separate object and its member', '2019-01-19 09:51:01'),
(690, 19, 1901201919, 189, '$count++;', '$count++;', '2019-01-19 09:51:04'),
(691, 19, 1901201919, 127, 'toLocaleString()', 'toExponential()', '2019-01-19 09:51:08'),
(692, 19, 1901201919, 185, 'echo ucwords($word)', 'echo ucfirst($word)', '2019-01-19 09:51:30'),
(693, 19, 1901201919, 87, 'multiplication', 'separate object and its member', '2019-01-19 09:52:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a1_categories`
--
ALTER TABLE `a1_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `a1_departments`
--
ALTER TABLE `a1_departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `a1_deputies`
--
ALTER TABLE `a1_deputies`
  ADD PRIMARY KEY (`deputy_id`);

--
-- Indexes for table `a1_exam`
--
ALTER TABLE `a1_exam`
  ADD PRIMARY KEY (`exam_id`);

--
-- Indexes for table `a1_question_bank`
--
ALTER TABLE `a1_question_bank`
  ADD PRIMARY KEY (`question_id`);

--
-- Indexes for table `a1_subjects`
--
ALTER TABLE `a1_subjects`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `a1_users`
--
ALTER TABLE `a1_users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `emailID` (`emailID`);

--
-- Indexes for table `a1_users_result`
--
ALTER TABLE `a1_users_result`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `a1_user_answers`
--
ALTER TABLE `a1_user_answers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a1_categories`
--
ALTER TABLE `a1_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `a1_departments`
--
ALTER TABLE `a1_departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `a1_deputies`
--
ALTER TABLE `a1_deputies`
  MODIFY `deputy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `a1_exam`
--
ALTER TABLE `a1_exam`
  MODIFY `exam_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `a1_question_bank`
--
ALTER TABLE `a1_question_bank`
  MODIFY `question_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=214;

--
-- AUTO_INCREMENT for table `a1_subjects`
--
ALTER TABLE `a1_subjects`
  MODIFY `subject_id` bigint(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `a1_users`
--
ALTER TABLE `a1_users`
  MODIFY `ID` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `a1_users_result`
--
ALTER TABLE `a1_users_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `a1_user_answers`
--
ALTER TABLE `a1_user_answers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=694;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
